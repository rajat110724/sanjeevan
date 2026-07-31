<?php  
 
  $row_22 = getRecord($sql);
  $ResultId = $row_22['id'];
  $UserId = $row_22['UserId'];

   $sql13 = "SELECT UserId,Marks AS marks_var, ( SELECT COUNT(Marks) + 1 FROM tbl_result WHERE (Marks > marks_var) AND TestId='$TestId' ) AS Rank FROM tbl_result WHERE TestId='$TestId'";
   $rncnt13 = getRow($sql13);
   $row33 = getList($sql13);
      foreach($row33 as $result){
        if($result['UserId'] == $UserId){
          $Rank = $result['Rank'];
        }
    }
?>
<?php 
use Dompdf\Dompdf; 
 // Instantiate and use the dompdf class 
$dompdf = new Dompdf();
$html = '';
$html.= '
<style>
table, td, th {  
  border: 1px solid #ddd;
  text-align: left;
}
table {
  border-collapse: collapse;
  width: 100%;
}
th, td {
  padding: 10px;
  padding-top: 5px;
}
.button {
  background-color: #008CBA; /* Green */
  border: none;
  color: white;
  padding: 15px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
  -webkit-transition-duration: 0.4s; /* Safari */
  transition-duration: 0.4s;
  border-radius: 8px;
}
.button1 {
  box-shadow: 0 8px 16px 0 rgba(0,0,0,0.2), 0 6px 20px 0 rgba(0,0,0,0.19);
}
.button2:hover {
  box-shadow: 0 12px 16px 0 rgba(0,0,0,0.24),0 17px 50px 0 rgba(0,0,0,0.19);
}
@media print {
  #printPageButton {
    display: none;
  }
    @page {
    margin-top: 30px;
    margin-bottom: 30px;
  }
}
.break_page {page-break-after: always;}
</style>
<table>
  <tr>
    <th colspan="7"><!-- <p style="text-align: left;">Roll No : '.$row_22['RollNo'].'</p> --><p style="text-align:center;"><img class="img-fluid" src="logo.png" alt="Yash Academy" style="width: 300px;"></p></th>
  </tr>
  <tr>
    <td colspan="4"><strong>Roll No : </strong> '.$row_22['RollNo'].'</td>
    <td colspan="3"><strong>Name : </strong> '.$row_22['Fname']." ".$row_22['Lname'].'</td>
    
  </tr>
  <tr>
    <td colspan="4"><strong>Department : </strong> '.$row_22['Department'].'</td>
    <td colspan="3"><strong>Test Name : </strong> '.$row_22['TestName'].'</td>
  </tr>
 <tr>
  <td colspan="4"><strong>Course : </strong> '.$row_22['Course'].'</td>
     <td colspan="3"><strong>Test Date : </strong> '.date("d-m-Y", strtotime(str_replace('-', '/',$row_22['StartDate']))).'</td>
  </tr>
  <tr>
    <td colspan="4"><strong>Rank : </strong> '.$Rank."/".$rncnt13.'</td>

  </tr>
  <tr>';
    $sql2 = "SELECT * FROM tbl_result_answer WHERE ResultId='$ResultId' AND UserId='$UserId' AND Answer=11";
    $rncnt2 = getRow($sql2);

    $sql5 = "SELECT * FROM tbl_result_answer WHERE ResultId='$ResultId' AND UserId='$UserId' AND Answer!=11";
    $rncnt5 = getRow($sql5);

    $TotCorrAns = 0;
    $sql3 = "SELECT Answer,id FROM tbl_question_answer WHERE TestSeriesId='$TestId'";
    $rncnt3 = getRow($sql3);
    $row3 = getList($sql3);
    foreach($row3 as $result){
      $QuesId = $result['id'];
      $CorrAns = $result['Answer'];
      $sql4 = "SELECT * FROM tbl_result_answer WHERE QuesId='$QuesId' AND ResultId='$ResultId' AND Answer!=11";
      $row4 = getRecord($sql4);
      $GiveAnswer = $row4['Answer'];
       //echo $CorrAns." - ".$GiveAnswer."&nbsp;";
      if($CorrAns == $GiveAnswer){
       
           $TotCorrAns = $TotCorrAns + 1;
      }
    }
     $wrong = $rncnt5 - $TotCorrAns;

     $sql6 = "SELECT * FROM tbl_test_series WHERE id='$TestId'";
     $row6 = getRecord($sql6);
     $CorrectPts = $row6['CorrectMark'];
     $IncorrectPts = $row6['IncorrectMark'];
     $UnattemptedPts = $row6['UnattemptedMark'];
     $tot_result = ($TotCorrAns* $CorrectPts) + ($wrong*$IncorrectPts) + ($rncnt2*$UnattemptedPts);
     $outofmarks = $rncnt3*$CorrectPts;
     $percentage = ($tot_result/$outofmarks) * 100;

     $sql9 = "SELECT MAX(Marks) As MaxMarks FROM tbl_result WHERE TestId='$TestId'";
     $row9 = getRecord($sql9);

     $sql7 = "SELECT MIN(Marks) As MinMarks FROM tbl_result WHERE TestId='$TestId'";
     $row7 = getRecord($sql7);

     $sql8 = "SELECT SUM(Marks) As SumMarks,Count(id) As Studs FROM tbl_result WHERE TestId='$TestId' AND UserId!=0";
     $row8 = getRecord($sql8);
     $AvgMarks = $row8['SumMarks']/$row8['Studs'];

    $html.= '<td colspan="7"><strong style="color: red;">TEST SUMMARY</strong></td>
  </tr><tr>
  <th>Test Summary</th>
  <th>No. of Qs.</th>
  <th>Marks</th>
  <th>Total Marks</th>
  <td>:</td>
  <td>'.$tot_result." out of ".$outofmarks.'</td>
  </tr>
  <tr>
  <td>Correct questions</td>
  <td>'.$TotCorrAns.'</td>
  <td>'.$TotCorrAns* $CorrectPts.'</td>
  <th>Percentage</th>
  <td>:</td>
  <td>'.number_format($percentage,2).'</td>
  </tr>
  <tr>
  <td>Incorrect questions</td>
  <td>'.$wrong.'</td>
  <td>'.$wrong*$IncorrectPts.'</td>
   <th>Max Marks</th>
  <td>:</td>
  <td>'.$row9['MaxMarks'].'</td>
  </tr>
  <tr>
  <td>Not attempted</td>
  <td>'.$rncnt2.'</td>
  <td>'.$rncnt2*$UnattemptedPts.'</td>
  <th>Min Marks</th>
  <td>:</td>
  <td>'.$row7['MinMarks'].'</td>
  </tr>
  
  <tr>
  <td>Total</td>
  <td>'.$TotCorrAns+$wrong+$rncnt2.'</td>
  <td>'.($TotCorrAns* $CorrectPts)+($wrong*$IncorrectPts)+($rncnt2*$UnattemptedPts).'</td>
  <th>Avg Marks</th>
  <td>:</td>
  <td>'.number_format($AvgMarks,2).'</td>
  </tr> 


  <tr>
  <td colspan="7"><strong style="color: red;">TOP 5 Rankers</strong></td>
  </tr>
   <tr>
  <th>Rank</th>
  <th>Name</th>
  <th>Marks</th>
  <th>Out of Marks</th>
  <th>Percentage</th>
  <th>Venue</th>
  </tr>';
  $i = 1;
  $sql11 = "SELECT tr.*,tu.Fname,tu.Lname FROM tbl_result tr LEFT JOIN tbl_users tu ON tr.UserId = tu.id WHERE tr.TestId='$UserId' ORDER BY tr.Marks DESC LIMIT 5";
  $row11 = getList($sql11);
  foreach($row11 as $result){
  $html.= '<tr>
    <td>&nbsp;'.$i.'. </td>
    <td>&nbsp;'.$result['Fname']." ".$result['Lname'].'</td>
    <td>&nbsp;'.$result['Marks'].'</td>
    <td>&nbsp;'.$result['OutOfMarks'].'</td>
    <td>&nbsp;'.$result['Percentage'].'%</td>
    <td>&nbsp;Nagpur</td>
  </tr>';
 $i++;}
  $html.= '<tr>
  <td colspan="7"><strong style="color: red;">Your Performance in recent 5 tests</strong></td>
  </tr>
  <tr>
  <th>Test Date</th>
  <th colspan="2">Test Name</th>
  <th>Marks</th>
  <th>Out of Marks</th>
  <th>Percentage</th>
  </tr>';
  $i = 1;
  $sql12 = "SELECT tr.*,tu.TestName FROM tbl_result tr LEFT JOIN tbl_test_series tu ON tr.TestId = tu.id WHERE tr.UserId='$TestId' ORDER BY tr.TestDate DESC LIMIT 5";
  $row12 = getList($sql12);
  foreach($row12 as $result){
  $html.= '<tr>
        <td>&nbsp;'.date("d-m-Y", strtotime(str_replace('-', '/',$result['TestDate']))).'</td>
        <td colspan="2">&nbsp;'.$result['TestName'].'</td>
        <td>&nbsp;'.$result['Marks'].'</td>
        <td>&nbsp;'.$result['OutOfMarks'].'</td>
       <td>&nbsp;'.$result['Percentage'].'</td>
      </tr>';
 }
$html.= '</table>
<table>
  <tr>
  <td colspan="26"><strong style="color: red;">Answer key</strong></td>
  </tr>';
$sql1 = "SELECT * FROM tbl_result_answer WHERE ResultId='$ResultId' AND UserId='$UserId' ORDER BY QuesId LIMIT 0,25";
$rncnt1 = getRow($sql1);
if($rncnt1 > 0){
  $html.= '<tr>
    <th>SR</th>';
    $i = 1;
    $row1 = getList($sql1);
    foreach($row1 as $result){
    $html.= '<td>'.$i.'</td>';
  $i++;} 
  $html.= '</tr>
 <tr>
  <th>CA</th>';
    $row1 = getList($sql1);
    foreach($row1 as $result){
      $Qid = $result['QuesId'];
      $sql14 = "SELECT Answer FROM tbl_question_answer WHERE id='$Qid'";
      $row14 = getRecord($sql14);
  $html.= '<td>'.$row14['Answer'].'</td>';
   }
$html.= '</tr> 
 <tr>
  <th>YA</th>';
    $row1 = getList($sql1);
    foreach($row1 as $result){
      if($result['Answer'] == 11){
        $Answer = 'NA';
      }
      else{
        $Answer = $result['Answer'];
      }
  $html.= '<td>'.$Answer.'</td>';
  } 
$html.= '</tr>';
 }

//2nd Row  
$sql1 = "SELECT * FROM tbl_result_answer WHERE ResultId='$ResultId' AND UserId='$UserId' ORDER BY QuesId LIMIT 25,25";
$rncnt1 = getRow($sql1);
if($rncnt1 > 0){
$html.= '<tr>
    <td colspan="26"></td>
</tr>

<tr>
    <th>SR</th>';
    $i=1;
    $row1 = getList($sql1);
    foreach($row1 as $result){
    $html.= '<td>'.$i.'</td>';
  $i++;} 
  $html.= '</tr>
 <tr>
  <th>CA</th>';
  
    $row1 = getList($sql1);
    foreach($row1 as $result){
      $Qid = $result['QuesId'];
      $sql14 = "SELECT Answer FROM tbl_question_answer WHERE id='$Qid'";
      $row14 = getRecord($sql14);
    
  $html.= '<td>'.$row14['Answer'].'</td>';
  } 
$html.= '</tr> 
 <tr>
  <th>YA</th>';
  
    $row1 = getList($sql1);
    foreach($row1 as $result){
      if($result['Answer'] == 11){
        $Answer = 'NA';
      }
      else{
        $Answer = $result['Answer'];
      }

  $html.= '<td>'.$Answer.'</td>';
   } 
$html.= '</tr>';
 }
$html.= '</table><table>';
//echo $html;
// Load content from html file 
$dompdf->loadHtml($html); 
 
// (Optional) Setup the paper size and orientation 
$dompdf->setPaper('A4', 'landscape'); 
 
// Render the HTML as PDF 
$dompdf->render(); 
 
$output = $dompdf->output();
$FileUrl = "pdf_files/result-".$TestId."-".$UserId.".pdf";
$FileName = "result-".$TestId."-".$UserId.".pdf";
file_put_contents($FileUrl, $output);
?>