/**
 * Reusable Fabric.js Drawing Module
 * Pass module_name + reference_id via data attributes on the root element.
 */
(function (window, $) {
    'use strict';

    if (!window.fabric) {
        console.error('Fabric.js is required for DrawingModule.');
        return;
    }

    var DrawingModule = function (root) {
        this.$root = $(root);
        this.moduleName = this.$root.data('module-name');
        this.referenceId = parseInt(this.$root.data('reference-id'), 10);
        this.title = this.$root.data('title') || '';
        this.routes = {
            list: this.$root.data('url-list'),
            save: this.$root.data('url-save'),
            show: this.$root.data('url-show'),
            update: this.$root.data('url-update'),
            destroy: this.$root.data('url-delete'),
            upload: this.$root.data('url-upload')
        };
        this.csrf = $('meta[name="csrf-token"]').attr('content');

        this.canvas = null;
        this.currentTool = 'select';
        this.drawingId = null;
        this.zoom = 1;
        this.isPanning = false;
        this.lastPos = { x: 0, y: 0 };
        this.shapeStart = null;
        this.activeShape = null;
        this.polygonPoints = [];
        this.history = [];
        this.historyIndex = -1;
        this.historyLock = false;
        this.recentColors = [];
        this.layers = [{ id: 1, name: 'Layer 1', visible: true }];
        this.activeLayerId = 1;
        this.layerSeq = 1;
        this.brushColor = '#000000';
        this.brushSize = 4;
        this.brushOpacity = 1;
        this.brushHardness = 1;
        this.isFullscreen = false;

        this.init();
    };

    DrawingModule.prototype.init = function () {
        var self = this;
        var canvasEl = this.$root.find('.dm-fabric-canvas')[0];
        var width = parseInt(this.$root.data('canvas-width'), 10) || 900;
        var height = parseInt(this.$root.data('canvas-height'), 10) || 560;

        this.canvas = new fabric.Canvas(canvasEl, {
            width: width,
            height: height,
            backgroundColor: '#ffffff',
            selection: true,
            preserveObjectStacking: true
        });

        this.bindUi();
        this.setTool('pencil');
        this.updateBrushPreview();
        this.pushHistory();
        this.loadList();

        this.canvas.on('path:created', function (e) {
            if (e.path) {
                e.path.set('layerId', self.activeLayerId);
                e.path.set('opacity', self.brushOpacity);
            }
            self.pushHistory();
        });

        this.canvas.on('object:modified', function () {
            self.pushHistory();
        });

        this.canvas.on('mouse:move', function (opt) {
            self.onMouseMove(opt);
        });

        this.canvas.on('mouse:down', function (opt) {
            self.onMouseDown(opt);
        });

        this.canvas.on('mouse:up', function (opt) {
            self.onMouseUp(opt);
        });

        this.canvas.on('mouse:wheel', function (opt) {
            var e = opt.e;
            if (e.ctrlKey) {
                e.preventDefault();
                e.stopPropagation();
                var delta = e.deltaY;
                self.setZoom(self.zoom * (delta > 0 ? 0.9 : 1.1));
            }
        });

        $(document).on('keydown.drawingModule', function (e) {
            if (!self.$root.is(':visible') && !self.$root.hasClass('dm-fullscreen')) {
                return;
            }
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z') {
                e.preventDefault();
                self.undo();
            } else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'y') {
                e.preventDefault();
                self.redo();
            } else if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
                e.preventDefault();
                self.save();
            } else if (e.key === 'Delete' || e.key === 'Backspace') {
                if (document.activeElement && /input|textarea|select/i.test(document.activeElement.tagName)) {
                    return;
                }
                e.preventDefault();
                self.deleteSelected();
            }
        });

        this.renderLayers();
        this.updateStatus();
    };

    DrawingModule.prototype.bindUi = function () {
        var self = this;

        this.$root.on('click', '[data-dm-tool]', function () {
            self.setTool($(this).data('dm-tool'));
        });

        this.$root.on('click', '[data-dm-action]', function () {
            var action = $(this).data('dm-action');
            if (typeof self[action] === 'function') {
                self[action]();
            }
        });

        this.$root.find('.dm-color-picker').on('input change', function () {
            self.setColor($(this).val());
        });

        this.$root.find('.dm-brush-size').on('input change', function () {
            self.brushSize = parseInt($(this).val(), 10) || 1;
            self.$root.find('.dm-brush-size-val').text(self.brushSize);
            self.applyBrush();
            self.updateBrushPreview();
        });

        this.$root.find('.dm-brush-opacity').on('input change', function () {
            self.brushOpacity = parseFloat($(this).val());
            self.$root.find('.dm-brush-opacity-val').text(Math.round(self.brushOpacity * 100) + '%');
            self.applyBrush();
            self.updateBrushPreview();
        });

        this.$root.find('.dm-brush-hardness').on('input change', function () {
            self.brushHardness = parseFloat($(this).val());
            self.$root.find('.dm-brush-hardness-val').text(Math.round(self.brushHardness * 100) + '%');
            self.applyBrush();
        });

        this.$root.find('.dm-hex-input').on('change', function () {
            var hex = $(this).val();
            if (/^#?[0-9a-fA-F]{6}$/.test(hex)) {
                if (hex.charAt(0) !== '#') {
                    hex = '#' + hex;
                }
                self.setColor(hex);
            }
        });

        this.$root.find('.dm-rgb-r, .dm-rgb-g, .dm-rgb-b').on('change', function () {
            var r = parseInt(self.$root.find('.dm-rgb-r').val(), 10) || 0;
            var g = parseInt(self.$root.find('.dm-rgb-g').val(), 10) || 0;
            var b = parseInt(self.$root.find('.dm-rgb-b').val(), 10) || 0;
            self.setColor(self.rgbToHex(r, g, b));
        });

        this.$root.find('.dm-trigger-bg-upload').on('click', function () {
            self.$root.find('.dm-bg-upload').trigger('click');
        });

        this.$root.find('.dm-bg-upload').on('change', function () {
            self.uploadBackground(this.files && this.files[0]);
            $(this).val('');
        });

        this.$root.find('.dm-image-tool-upload').on('change', function () {
            self.insertImageFile(this.files && this.files[0]);
            $(this).val('');
        });

        this.$root.on('click', '.dm-recent-swatch', function () {
            self.setColor($(this).data('color'));
        });

        this.$root.on('click', '.dm-saved-item', function (e) {
            if ($(e.target).closest('[data-dm-delete-id]').length) {
                return;
            }
            self.loadDrawing($(this).data('id'));
        });

        this.$root.on('click', '[data-dm-delete-id]', function (e) {
            e.stopPropagation();
            self.deleteDrawing($(this).data('dm-delete-id'));
        });

        this.$root.on('click', '[data-dm-layer-id]', function () {
            self.activeLayerId = parseInt($(this).data('dm-layer-id'), 10);
            self.renderLayers();
        });

        this.$root.on('click', '[data-dm-layer-hide]', function (e) {
            e.stopPropagation();
            var id = parseInt($(this).data('dm-layer-hide'), 10);
            self.toggleLayer(id);
        });

        this.$root.on('click', '[data-dm-layer-delete]', function (e) {
            e.stopPropagation();
            var id = parseInt($(this).data('dm-layer-delete'), 10);
            self.deleteLayer(id);
        });
    };

    DrawingModule.prototype.toast = function (type, message) {
        if (window.toastr) {
            toastr[type](message);
        } else if (window.alert) {
            alert(message);
        }
    };

    DrawingModule.prototype.setColor = function (hex) {
        this.brushColor = hex;
        this.$root.find('.dm-color-picker').val(hex);
        this.$root.find('.dm-hex-input').val(hex);
        var rgb = this.hexToRgb(hex);
        if (rgb) {
            this.$root.find('.dm-rgb-r').val(rgb.r);
            this.$root.find('.dm-rgb-g').val(rgb.g);
            this.$root.find('.dm-rgb-b').val(rgb.b);
        }
        this.pushRecentColor(hex);
        this.applyBrush();
        this.updateBrushPreview();
        var active = this.canvas.getActiveObject();
        if (active && !active.isDrawing) {
            if (active.type === 'i-text' || active.type === 'textbox') {
                active.set('fill', hex);
            } else if (active.stroke !== undefined) {
                active.set('stroke', hex);
            }
            this.canvas.requestRenderAll();
        }
    };

    DrawingModule.prototype.pushRecentColor = function (hex) {
        this.recentColors = this.recentColors.filter(function (c) { return c !== hex; });
        this.recentColors.unshift(hex);
        this.recentColors = this.recentColors.slice(0, 8);
        var $box = this.$root.find('.dm-recent-colors').empty();
        this.recentColors.forEach(function (c) {
            $box.append('<span class="dm-recent-swatch" data-color="' + c + '" style="background:' + c + '"></span>');
        });
    };

    DrawingModule.prototype.updateBrushPreview = function () {
        var size = Math.max(2, Math.min(40, this.brushSize));
        this.$root.find('.dm-brush-preview-dot').css({
            width: size + 'px',
            height: size + 'px',
            background: this.brushColor,
            opacity: this.brushOpacity
        });
    };

    DrawingModule.prototype.setTool = function (tool) {
        this.currentTool = tool;
        this.$root.find('[data-dm-tool]').removeClass('active');
        this.$root.find('[data-dm-tool="' + tool + '"]').addClass('active');

        this.canvas.isDrawingMode = false;
        this.canvas.selection = true;
        this.canvas.defaultCursor = 'default';
        this.canvas.forEachObject(function (obj) {
            obj.selectable = true;
            obj.evented = true;
        });

        if (tool === 'pan') {
            this.canvas.selection = false;
            this.canvas.defaultCursor = 'grab';
            this.canvas.forEachObject(function (obj) {
                obj.selectable = false;
                obj.evented = false;
            });
        } else if (this.isDrawingTool(tool)) {
            this.canvas.isDrawingMode = true;
            this.applyBrush();
        } else if (tool === 'select') {
            this.canvas.selection = true;
        } else {
            this.canvas.selection = false;
            this.canvas.forEachObject(function (obj) {
                obj.selectable = false;
                obj.evented = false;
            });
        }

        if (tool === 'text') {
            this.addText();
            this.setTool('select');
        } else if (tool === 'image') {
            this.$root.find('.dm-image-tool-upload').trigger('click');
            this.setTool('select');
        } else if (tool === 'signature') {
            this.addSignaturePad();
        }

        this.polygonPoints = [];
        this.updateStatus();
    };

    DrawingModule.prototype.isDrawingTool = function (tool) {
        return ['pencil', 'brush', 'marker', 'highlighter', 'eraser', 'freehand'].indexOf(tool) !== -1;
    };

    DrawingModule.prototype.applyBrush = function () {
        var color = this.brushColor;
        var width = this.brushSize;
        var opacity = this.brushOpacity;

        if (this.currentTool === 'eraser') {
            this.canvas.freeDrawingBrush = new fabric.PencilBrush(this.canvas);
            this.canvas.freeDrawingBrush.color = '#ffffff';
            this.canvas.freeDrawingBrush.width = Math.max(8, width * 2);
            return;
        }

        if (this.currentTool === 'highlighter') {
            color = this.hexToRgba(this.brushColor, 0.35);
            width = Math.max(12, width * 3);
        } else if (this.currentTool === 'marker') {
            width = Math.max(6, width * 1.8);
            color = this.hexToRgba(this.brushColor, Math.min(1, opacity * 0.85));
        } else if (this.currentTool === 'brush') {
            width = Math.max(2, width * (0.5 + this.brushHardness));
            color = this.hexToRgba(this.brushColor, opacity);
        } else {
            color = this.hexToRgba(this.brushColor, opacity);
        }

        this.canvas.freeDrawingBrush = new fabric.PencilBrush(this.canvas);
        this.canvas.freeDrawingBrush.color = color;
        this.canvas.freeDrawingBrush.width = width;
    };

    DrawingModule.prototype.onMouseDown = function (opt) {
        if (this.currentTool === 'pan') {
            this.isPanning = true;
            this.lastPos = { x: opt.e.clientX, y: opt.e.clientY };
            this.$root.find('.dm-canvas-inner').addClass('dm-panning');
            return;
        }

        if (this.isDrawingTool(this.currentTool) || this.currentTool === 'select' || this.currentTool === 'signature') {
            return;
        }

        var pointer = this.canvas.getPointer(opt.e);
        this.shapeStart = pointer;

        var common = {
            left: pointer.x,
            top: pointer.y,
            stroke: this.brushColor,
            strokeWidth: Math.max(1, this.brushSize / 2),
            fill: 'transparent',
            opacity: this.brushOpacity,
            selectable: false,
            evented: false,
            layerId: this.activeLayerId
        };

        if (this.currentTool === 'line' || this.currentTool === 'arrow') {
            this.activeShape = new fabric.Line([pointer.x, pointer.y, pointer.x, pointer.y], common);
        } else if (this.currentTool === 'rectangle') {
            this.activeShape = new fabric.Rect($.extend({}, common, { width: 0, height: 0 }));
        } else if (this.currentTool === 'circle') {
            this.activeShape = new fabric.Circle($.extend({}, common, { radius: 1, originX: 'center', originY: 'center' }));
        } else if (this.currentTool === 'ellipse') {
            this.activeShape = new fabric.Ellipse($.extend({}, common, { rx: 1, ry: 1, originX: 'center', originY: 'center' }));
        } else if (this.currentTool === 'triangle') {
            this.activeShape = new fabric.Triangle($.extend({}, common, { width: 1, height: 1 }));
        } else if (this.currentTool === 'polygon') {
            this.polygonPoints.push({ x: pointer.x, y: pointer.y });
            if (this.polygonPoints.length >= 3 && opt.e.detail === 2) {
                var poly = new fabric.Polygon(this.polygonPoints.slice(), $.extend({}, common, {
                    left: 0,
                    top: 0,
                    fill: 'rgba(0,0,0,0)'
                }));
                this.canvas.add(poly);
                this.polygonPoints = [];
                this.pushHistory();
            }
            return;
        }

        if (this.activeShape) {
            this.canvas.add(this.activeShape);
        }
    };

    DrawingModule.prototype.onMouseMove = function (opt) {
        var pointer = this.canvas.getPointer(opt.e);
        this.$root.find('.dm-coords').text('X: ' + Math.round(pointer.x) + '  Y: ' + Math.round(pointer.y));

        if (this.isPanning && this.currentTool === 'pan') {
            var vpt = this.canvas.viewportTransform;
            vpt[4] += opt.e.clientX - this.lastPos.x;
            vpt[5] += opt.e.clientY - this.lastPos.y;
            this.canvas.requestRenderAll();
            this.lastPos = { x: opt.e.clientX, y: opt.e.clientY };
            return;
        }

        if (!this.shapeStart || !this.activeShape) {
            return;
        }

        var x = this.shapeStart.x;
        var y = this.shapeStart.y;

        if (this.currentTool === 'line' || this.currentTool === 'arrow') {
            this.activeShape.set({ x2: pointer.x, y2: pointer.y });
        } else if (this.currentTool === 'rectangle' || this.currentTool === 'triangle') {
            this.activeShape.set({
                width: Math.abs(pointer.x - x),
                height: Math.abs(pointer.y - y),
                left: Math.min(x, pointer.x),
                top: Math.min(y, pointer.y)
            });
        } else if (this.currentTool === 'circle') {
            var r = Math.sqrt(Math.pow(pointer.x - x, 2) + Math.pow(pointer.y - y, 2));
            this.activeShape.set({ radius: r, left: x, top: y });
        } else if (this.currentTool === 'ellipse') {
            this.activeShape.set({
                rx: Math.abs(pointer.x - x),
                ry: Math.abs(pointer.y - y),
                left: x,
                top: y
            });
        }

        this.canvas.requestRenderAll();
    };

    DrawingModule.prototype.onMouseUp = function () {
        if (this.isPanning) {
            this.isPanning = false;
            this.$root.find('.dm-canvas-inner').removeClass('dm-panning');
        }

        if (this.activeShape) {
            if (this.currentTool === 'arrow') {
                this.convertLineToArrow(this.activeShape);
            }
            this.activeShape.set({ selectable: true, evented: true });
            this.canvas.setActiveObject(this.activeShape);
            this.activeShape = null;
            this.shapeStart = null;
            this.pushHistory();
            this.setTool('select');
        }
    };

    DrawingModule.prototype.convertLineToArrow = function (line) {
        var x1 = line.x1;
        var y1 = line.y1;
        var x2 = line.x2;
        var y2 = line.y2;
        var angle = Math.atan2(y2 - y1, x2 - x1);
        var headLen = 14 + this.brushSize;
        var points = [
            { x: x2, y: y2 },
            {
                x: x2 - headLen * Math.cos(angle - Math.PI / 6),
                y: y2 - headLen * Math.sin(angle - Math.PI / 6)
            },
            {
                x: x2 - headLen * Math.cos(angle + Math.PI / 6),
                y: y2 - headLen * Math.sin(angle + Math.PI / 6)
            }
        ];
        var head = new fabric.Polygon(points, {
            fill: this.brushColor,
            stroke: this.brushColor,
            opacity: this.brushOpacity,
            selectable: true,
            layerId: this.activeLayerId
        });
        var group = new fabric.Group([line, head], {
            selectable: true,
            layerId: this.activeLayerId
        });
        this.canvas.remove(line);
        this.canvas.add(group);
        this.activeShape = group;
    };

    DrawingModule.prototype.addText = function () {
        var text = new fabric.IText('Double-click to edit', {
            left: 80,
            top: 80,
            fill: this.brushColor,
            fontSize: 20 + this.brushSize,
            opacity: this.brushOpacity,
            layerId: this.activeLayerId
        });
        this.canvas.add(text);
        this.canvas.setActiveObject(text);
        this.pushHistory();
    };

    DrawingModule.prototype.addSignaturePad = function () {
        this.setTool('pencil');
        this.brushSize = Math.max(this.brushSize, 3);
        this.$root.find('.dm-brush-size').val(this.brushSize).trigger('change');
        this.toast('info', 'Signature mode: draw with the pencil, then Save.');
    };

    DrawingModule.prototype.insertImageFile = function (file) {
        var self = this;
        if (!file) {
            return;
        }
        var reader = new FileReader();
        reader.onload = function (e) {
            fabric.Image.fromURL(e.target.result, function (img) {
                var maxW = self.canvas.getWidth() * 0.6;
                if (img.width > maxW) {
                    img.scaleToWidth(maxW);
                }
                img.set({
                    left: 40,
                    top: 40,
                    layerId: self.activeLayerId
                });
                self.canvas.add(img);
                self.canvas.setActiveObject(img);
                self.pushHistory();
            }, { crossOrigin: 'anonymous' });
        };
        reader.readAsDataURL(file);
    };

    DrawingModule.prototype.uploadBackground = function (file) {
        var self = this;
        if (!file) {
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            this.toast('error', 'Max upload size is 10MB.');
            return;
        }

        var formData = new FormData();
        formData.append('image', file);
        formData.append('_token', this.csrf);
        formData.append('reference_id', this.referenceId);

        $.ajax({
            url: this.routes.upload,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (res) {
                if (!res.status) {
                    self.toast('error', res.message || 'Upload failed');
                    return;
                }
                fabric.Image.fromURL(res.url, function (img) {
                    var cw = self.canvas.getWidth();
                    var ch = self.canvas.getHeight();
                    var scale = Math.min(cw / img.width, ch / img.height);
                    self.canvas.setBackgroundImage(img, self.canvas.requestRenderAll.bind(self.canvas), {
                        scaleX: scale,
                        scaleY: scale,
                        left: (cw - img.width * scale) / 2,
                        top: (ch - img.height * scale) / 2
                    });
                    self.pushHistory();
                    self.toast('success', 'Background image loaded. Draw over it.');
                }, { crossOrigin: 'anonymous' });
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Upload failed';
                self.toast('error', msg);
            }
        });
    };

    DrawingModule.prototype.pushHistory = function () {
        if (this.historyLock) {
            return;
        }
        var json = JSON.stringify(this.canvas.toJSON(['layerId']));
        this.history = this.history.slice(0, this.historyIndex + 1);
        this.history.push(json);
        if (this.history.length > 50) {
            this.history.shift();
        }
        this.historyIndex = this.history.length - 1;
    };

    DrawingModule.prototype.undo = function () {
        if (this.historyIndex <= 0) {
            return;
        }
        this.historyIndex -= 1;
        this.restoreHistory();
    };

    DrawingModule.prototype.redo = function () {
        if (this.historyIndex >= this.history.length - 1) {
            return;
        }
        this.historyIndex += 1;
        this.restoreHistory();
    };

    DrawingModule.prototype.restoreHistory = function () {
        var self = this;
        this.historyLock = true;
        this.canvas.loadFromJSON(this.history[this.historyIndex], function () {
            self.canvas.requestRenderAll();
            self.applyLayerVisibility();
            self.historyLock = false;
        });
    };

    DrawingModule.prototype.clearCanvas = function () {
        this.canvas.clear();
        this.canvas.backgroundColor = '#ffffff';
        this.canvas.requestRenderAll();
        this.pushHistory();
    };

    DrawingModule.prototype.resetCanvas = function () {
        this.setDrawingId(null);
        this.$root.find('.dm-title-input').val(this.title || '');
        this.clearCanvas();
        this.setZoom(1);
        this.canvas.setViewportTransform([1, 0, 0, 1, 0, 0]);
        this.toast('info', 'Canvas reset.');
    };

    DrawingModule.prototype.deleteSelected = function () {
        var active = this.canvas.getActiveObjects();
        if (!active.length) {
            return;
        }
        active.forEach(function (obj) {
            this.canvas.remove(obj);
        }.bind(this));
        this.canvas.discardActiveObject();
        this.canvas.requestRenderAll();
        this.pushHistory();
    };

    DrawingModule.prototype.setZoom = function (value) {
        this.zoom = Math.max(0.25, Math.min(3, value));
        this.$root.find('.dm-canvas-inner').css('transform', 'scale(' + this.zoom + ')');
        this.updateStatus();
    };

    DrawingModule.prototype.zoomIn = function () {
        this.setZoom(this.zoom * 1.15);
    };

    DrawingModule.prototype.zoomOut = function () {
        this.setZoom(this.zoom / 1.15);
    };

    DrawingModule.prototype.toggleFullscreen = function () {
        this.isFullscreen = !this.isFullscreen;
        this.$root.toggleClass('dm-fullscreen', this.isFullscreen);
        this.canvas.calcOffset();
    };

    DrawingModule.prototype.toggleDarkMode = function () {
        this.$root.toggleClass('dm-dark');
    };

    DrawingModule.prototype.addLayer = function () {
        this.layerSeq += 1;
        this.layers.push({
            id: this.layerSeq,
            name: 'Layer ' + this.layerSeq,
            visible: true
        });
        this.activeLayerId = this.layerSeq;
        this.renderLayers();
    };

    DrawingModule.prototype.toggleLayer = function (id) {
        var layer = this.layers.find(function (l) { return l.id === id; });
        if (!layer) {
            return;
        }
        layer.visible = !layer.visible;
        this.applyLayerVisibility();
        this.renderLayers();
    };

    DrawingModule.prototype.deleteLayer = function (id) {
        if (this.layers.length <= 1) {
            this.toast('error', 'At least one layer is required.');
            return;
        }
        var self = this;
        this.canvas.getObjects().slice().forEach(function (obj) {
            if (obj.layerId === id) {
                self.canvas.remove(obj);
            }
        });
        this.layers = this.layers.filter(function (l) { return l.id !== id; });
        if (this.activeLayerId === id) {
            this.activeLayerId = this.layers[0].id;
        }
        this.pushHistory();
        this.renderLayers();
    };

    DrawingModule.prototype.mergeLayers = function () {
        this.canvas.getObjects().forEach(function (obj) {
            obj.layerId = this.activeLayerId;
        }.bind(this));
        var keep = this.layers.find(function (l) { return l.id === this.activeLayerId; }.bind(this));
        this.layers = keep ? [keep] : this.layers.slice(0, 1);
        this.activeLayerId = this.layers[0].id;
        this.pushHistory();
        this.renderLayers();
        this.toast('success', 'Layers merged.');
    };

    DrawingModule.prototype.applyLayerVisibility = function () {
        var map = {};
        this.layers.forEach(function (l) {
            map[l.id] = l.visible;
        });
        this.canvas.getObjects().forEach(function (obj) {
            var visible = map[obj.layerId];
            if (typeof visible === 'undefined') {
                visible = true;
            }
            obj.visible = visible;
        });
        this.canvas.requestRenderAll();
    };

    DrawingModule.prototype.renderLayers = function () {
        var self = this;
        var $list = this.$root.find('.dm-layer-list').empty();
        this.layers.forEach(function (layer) {
            var active = layer.id === self.activeLayerId ? ' active' : '';
            var eye = layer.visible ? 'fa-eye' : 'fa-eye-slash';
            $list.append(
                '<li class="' + active + '" data-dm-layer-id="' + layer.id + '">' +
                '<button type="button" class="dm-btn" data-dm-layer-hide="' + layer.id + '" title="Hide/Show"><i class="fas ' + eye + '"></i></button>' +
                '<span class="dm-layer-name">' + layer.name + '</span>' +
                '<button type="button" class="dm-btn dm-danger" data-dm-layer-delete="' + layer.id + '" title="Delete"><i class="fas fa-trash"></i></button>' +
                '</li>'
            );
        });
    };

    DrawingModule.prototype.getPayload = function () {
        var title = this.$root.find('.dm-title-input').val() || this.title || (this.moduleName + ' #' + this.referenceId);
        return {
            _token: this.csrf,
            module_name: this.moduleName,
            reference_id: this.referenceId,
            title: title,
            image_base64: this.canvas.toDataURL({ format: 'png', multiplier: 1 }),
            canvas_json: JSON.stringify(this.canvas.toJSON(['layerId'])),
            image_width: this.canvas.getWidth(),
            image_height: this.canvas.getHeight()
        };
    };

    DrawingModule.prototype.setDrawingId = function (id) {
        this.drawingId = id || null;
        this.$root.find('.dm-drawing-id').val(this.drawingId || '');
        this.$root.find('.dm-update-btn').prop('disabled', !this.drawingId);
        this.$root.find('.dm-saved-item').removeClass('active');
        if (this.drawingId) {
            this.$root.find('.dm-saved-item[data-id="' + this.drawingId + '"]').addClass('active');
        }
    };

    /**
     * Always create a NEW drawing (supports multiple images per MRD).
     */
    DrawingModule.prototype.save = function () {
        var self = this;
        var payload = this.getPayload();

        $.ajax({
            url: this.routes.save,
            method: 'POST',
            data: payload,
            success: function (res) {
                if (!res.status) {
                    self.toast('error', res.message || 'Save failed');
                    return;
                }
                self.setDrawingId(res.item.id);
                self.toast('success', 'New drawing saved');
                self.loadList();
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Save failed';
                self.toast('error', msg);
            }
        });
    };

    /**
     * Overwrite the currently loaded drawing.
     */
    DrawingModule.prototype.updateDrawing = function () {
        var self = this;
        if (!this.drawingId) {
            this.toast('info', 'Load a saved drawing first, or use Save New.');
            return;
        }

        var payload = this.getPayload();
        payload._method = 'PUT';

        $.ajax({
            url: this.routes.update.replace('__ID__', this.drawingId),
            method: 'POST',
            data: payload,
            success: function (res) {
                if (!res.status) {
                    self.toast('error', res.message || 'Update failed');
                    return;
                }
                self.toast('success', 'Drawing updated');
                self.loadList();
            },
            error: function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Update failed';
                self.toast('error', msg);
            }
        });
    };

    /**
     * Start a fresh canvas without deleting saved drawings.
     */
    DrawingModule.prototype.newDrawing = function () {
        this.setDrawingId(null);
        this.clearCanvas();
        this.setZoom(1);
        this.canvas.setViewportTransform([1, 0, 0, 1, 0, 0]);
        var baseTitle = this.title || ('MRD ' + this.referenceId);
        this.$root.find('.dm-title-input').val(baseTitle);
        this.toast('info', 'New canvas ready. Draw and click Save New.');
    };

    DrawingModule.prototype.loadList = function () {
        var self = this;
        $.ajax({
            url: this.routes.list,
            method: 'GET',
            data: {
                module_name: this.moduleName,
                reference_id: this.referenceId
            },
            success: function (res) {
                var $list = self.$root.find('.dm-saved-list').empty();
                if (!res.status || !res.items.length) {
                    $list.append('<li class="text-muted">No saved drawings</li>');
                    return;
                }
                res.items.forEach(function (item, index) {
                    var active = String(self.drawingId) === String(item.id) ? ' active' : '';
                    var title = item.title || ('Drawing #' + (res.items.length - index));
                    var date = item.updated_at || item.created_at || '';
                    var thumb = item.image_url
                        ? '<img class="dm-saved-thumb" src="' + item.image_url + '" alt="">'
                        : '<span class="dm-saved-thumb"></span>';
                    $list.append(
                        '<li class="dm-saved-item' + active + '" data-id="' + item.id + '">' +
                        thumb +
                        '<span class="dm-saved-meta">' +
                        '<span class="dm-saved-title">' + title + '</span>' +
                        '<span class="dm-saved-date">' + date + '</span>' +
                        '</span>' +
                        '<button type="button" class="dm-btn dm-danger" data-dm-delete-id="' + item.id + '" title="Delete"><i class="fas fa-trash"></i></button>' +
                        '</li>'
                    );
                });
            }
        });
    };

    DrawingModule.prototype.loadDrawing = function (id) {
        var self = this;
        $.ajax({
            url: this.routes.show.replace('__ID__', id),
            method: 'GET',
            success: function (res) {
                if (!res.status || !res.item) {
                    self.toast('error', res.message || 'Unable to load drawing');
                    return;
                }
                self.setDrawingId(res.item.id);
                self.$root.find('.dm-title-input').val(res.item.title || '');
                self.historyLock = true;
                self.canvas.loadFromJSON(res.item.canvas_json || '{}', function () {
                    self.canvas.requestRenderAll();
                    self.historyLock = false;
                    self.history = [];
                    self.historyIndex = -1;
                    self.pushHistory();
                    self.toast('success', 'Drawing loaded — use Update to overwrite, or Save New for another copy');
                });
            },
            error: function () {
                self.toast('error', 'Unable to load drawing');
            }
        });
    };

    DrawingModule.prototype.deleteDrawing = function (id) {
        var self = this;
        if (!window.confirm('Delete this drawing?')) {
            return;
        }
        $.ajax({
            url: this.routes.destroy.replace('__ID__', id),
            method: 'POST',
            data: { _token: this.csrf, _method: 'DELETE' },
            success: function (res) {
                if (!res.status) {
                    self.toast('error', res.message || 'Delete failed');
                    return;
                }
                if (String(self.drawingId) === String(id)) {
                    self.resetCanvas();
                }
                self.toast('success', res.message || 'Deleted');
                self.loadList();
            },
            error: function () {
                self.toast('error', 'Delete failed');
            }
        });
    };

    DrawingModule.prototype.downloadPng = function () {
        this.downloadDataUrl(this.canvas.toDataURL({ format: 'png' }), 'drawing.png');
    };

    DrawingModule.prototype.downloadJpeg = function () {
        var prev = this.canvas.backgroundColor;
        this.canvas.backgroundColor = '#ffffff';
        this.canvas.requestRenderAll();
        this.downloadDataUrl(this.canvas.toDataURL({ format: 'jpeg', quality: 0.92 }), 'drawing.jpg');
        this.canvas.backgroundColor = prev;
        this.canvas.requestRenderAll();
    };

    DrawingModule.prototype.downloadPdf = function () {
        if (!window.jspdf || !window.jspdf.jsPDF) {
            this.toast('error', 'PDF library not loaded');
            return;
        }
        var dataUrl = this.canvas.toDataURL({ format: 'png' });
        var pdf = new window.jspdf.jsPDF({
            orientation: this.canvas.getWidth() >= this.canvas.getHeight() ? 'l' : 'p',
            unit: 'px',
            format: [this.canvas.getWidth(), this.canvas.getHeight()]
        });
        pdf.addImage(dataUrl, 'PNG', 0, 0, this.canvas.getWidth(), this.canvas.getHeight());
        pdf.save('drawing.pdf');
    };

    DrawingModule.prototype.printDrawing = function () {
        var dataUrl = this.canvas.toDataURL({ format: 'png' });
        var win = window.open('', '_blank');
        if (!win) {
            this.toast('error', 'Popup blocked. Allow popups to print.');
            return;
        }
        win.document.write('<html><head><title>Print Drawing</title></head><body style="margin:0;text-align:center;">');
        win.document.write('<img src="' + dataUrl + '" style="max-width:100%;" onload="window.focus();window.print();"/>');
        win.document.write('</body></html>');
        win.document.close();
    };

    DrawingModule.prototype.downloadDataUrl = function (dataUrl, filename) {
        var a = document.createElement('a');
        a.href = dataUrl;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
    };

    DrawingModule.prototype.updateStatus = function () {
        this.$root.find('.dm-zoom-label').text(Math.round(this.zoom * 100) + '%');
        this.$root.find('.dm-tool-label').text(this.currentTool);
    };

    DrawingModule.prototype.hexToRgb = function (hex) {
        var result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
        return result ? {
            r: parseInt(result[1], 16),
            g: parseInt(result[2], 16),
            b: parseInt(result[3], 16)
        } : null;
    };

    DrawingModule.prototype.rgbToHex = function (r, g, b) {
        function toHex(v) {
            var h = Math.max(0, Math.min(255, v)).toString(16);
            return h.length === 1 ? '0' + h : h;
        }
        return '#' + toHex(r) + toHex(g) + toHex(b);
    };

    DrawingModule.prototype.hexToRgba = function (hex, alpha) {
        var rgb = this.hexToRgb(hex);
        if (!rgb) {
            return hex;
        }
        return 'rgba(' + rgb.r + ',' + rgb.g + ',' + rgb.b + ',' + alpha + ')';
    };

    window.DrawingModule = DrawingModule;

    window.initDrawingModules = function (selector) {
        selector = selector || '.drawing-module';
        $(selector).each(function () {
            if ($(this).data('dm-initialized')) {
                return;
            }
            $(this).data('dm-initialized', true);
            $(this).data('dm-instance', new DrawingModule(this));
        });
    };

    $(function () {
        window.initDrawingModules();
    });
})(window, jQuery);
