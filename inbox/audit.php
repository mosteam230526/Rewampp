<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');
class Audit extends CI_Controller
{
  public function __construct()
  {
    parent::__construct();
    $this->load->model('employeedetails', "", true);
    $this->load->library('form_validation');
    $this->load->library('utilities');
    $this->load->library('navigationmenu');
    $this->load->model('inbox/audit_model');
    $this->load->library('session');
    $this->load->model('inbox/header_model');

  }
  function index()
  {
    // echo "haiii";
  }

  function pendinglist()
  {

    $data['title'] = "Audit";
    $data['empcode'] = $this->session->userdata("user_id");
    $data['employeedetails'] = $this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
    $data['navigationmenu'] = $this->navigationmenu->navigationTabs();
    $titleData['title'] = "Audit";
    $arr['page'] = 'cms';
    $user_id = $this->session->userdata("user_id");


    $list_display = "";


    $user_list = $this->audit_model->get_user_master();

    foreach ($user_list as $empcode) {

      $plan_list = $this->audit_model->getReports($empcode->empcode);
      $i = 1;
      foreach ($plan_list as $list) {
        // print_r($list);
        $nc_list = $this->audit_model->getpdfData($list->uniq_slno);

        $j = 1;
        foreach ($nc_list as $ncdta) {

          $linkPDF = "<a href='" . base_url() . "index.php/audit/sdpdf/$ncdta->uniq_slno/$ncdta->nc_no'>PDF</a>";

          $typename = $this->utilities->getConditionData(array(
            'table' => 'audit_type_master',
            'field' => 'type_name',
            'required_field' => 'type_name'
            ,
            'condition' => ' and `type_id`="' . $list->audit_type_id . '" '
          ));

          $deptname = $this->employeedetails->getDeptName($list->audit_dept);
          $location = $this->employeedetails->getLocation($list->audit_dept);

          $date = date("d-F-y", strtotime($list->audit_act_date));

          $nc_status = '';
          $color = "";
          if ($ncdta->nc_sts == '1' || $ncdta->nc_sts == '0') {
            $nc_status = "Open";
          }
          if ($ncdta->nc_sts == '2') {
            $nc_status = "Closed";
          }
          if ($this->input->post('nc_sts') == '3') {
            $nc_status = "Cancelled";
          }

          if ($list->secondary != '0') {
            $auditor = $this->employeedetails->getName($list->auditor_empcode) . ",<br>" . $this->employeedetails->getName($list->secondary);
          } else {
            $auditor = $this->employeedetails->getName($list->auditor_empcode);
          }

          $pro_date = $this->utilities->getConditionData(array(
            'table' => 'audit_deligate_action',
            'field' => 'pro_date_comp',
            'required_field' => 'pro_date_comp'
            ,
            'condition' => ' and `nc_no`="' . $ncdta->nc_no . '" '
          ));

          if ($pro_date != '0000-00-00') {
            $pro_date = date("d-F-y", strtotime($pro_date));
          } else {
            $pro_date = "";
          }
          if ($this->input->post("nc_sts") == "3") {
            $pro_date_view = "";
          } else {
            $pro_date_view = $pro_date;
          }

          $list_display .= "<tr>
                                              <!--<td>" . $j . "<br></td>-->
                                               <td>$ncdta->nc_no<br>$linkPDF<input type='hidden' name='uniq_slno[]' id='uniq_slno' value='" . $list->uniq_slno . "'/></td>
                                               <td>$list->audit_id</td>
                                               <td>$typename</td>
                                                <td>" . $location . "</td>
                                               <td>" . $deptname . "</td>
                                               <td>$ncdta->requirement</td>
                                               <td>$ncdta->failure</td>
                                               <td>$ncdta->evidence</td>
                                               <td>$date</td>
                                                <td>$pro_date_view</td>
                                               <td>" . $auditor . "</td>
                                               <td>" . $this->employeedetails->getName($list->deligate) . "</td>
                                               <td $color>$nc_status</td>";
          $j++;
        }
        $i++;
      }
    }



    //     $plan_list=$this->audit_model->getReports($user_id);
//
//     //print_r($plan_list);
//             $i=1;
//                      foreach($plan_list as $list){
//                         // print_r($list);
//                          $nc_list=$this->audit_model->getpdfData($list->uniq_slno);
//
//                          $j=1;
//                           foreach($nc_list as $ncdta){
//
//                            $linkPDF="<a href='".base_url()."index.php/audit/sdpdf/$ncdta->uniq_slno/$ncdta->nc_no'>PDF</a>";
//
//                            $typename=$this->utilities->getConditionData(array('table'=>'audit_type_master',
//                                            'field'=>'type_name','required_field'=>'type_name'
//                                            ,'condition'=>' and `type_id`="'.$list->audit_type_id.'" '));
//
//                            $deptname=$this->employeedetails->getDeptName($list->audit_dept);
//                            $location=$this->employeedetails->getLocation($list->audit_dept);
//
//                            $date=date("d-F-y",strtotime($list->audit_act_date));
//
//                              $nc_status='';
//                                  $color="";
//                             if($ncdta->nc_sts=='1' || $ncdta->nc_sts=='0' ){
//                                $nc_status="Open";
//                                }
//                           if($ncdta->nc_sts=='2'){
//                                $nc_status="Closed";
//                                }
//                                if($this->input->post('nc_sts')=='3'){
//                                    $nc_status="Cancelled";
//                                }
//
//                              if($list->secondary!='0'){
//                                $auditor=$this->employeedetails->getName($list->auditor_empcode).",<br>".$this->employeedetails->getName($list->secondary);
//                              }else{
//                                  $auditor=$this->employeedetails->getName($list->auditor_empcode);
//                              }
//
//                                $pro_date=$this->utilities->getConditionData(array('table'=>'audit_deligate_action',
//                                            'field'=>'pro_date_comp','required_field'=>'pro_date_comp'
//                                            ,'condition'=>' and `nc_no`="'.$ncdta->nc_no.'" '));
//
//                                if($pro_date!='0000-00-00'){
//                                   $pro_date=date("d-F-y",strtotime($pro_date));
//                                      }else{
//                                   $pro_date="";
//                                   }
//                                   if($this->input->post("nc_sts")=="3"){
//                                   $pro_date_view="";
//                                     }else{
//                                   $pro_date_view=$pro_date;
//                                   }
//
//                            $list_display.="<tr>
//                                              <!--<td>".$j."<br>
//
//                                              </td>-->
//                                               <td>$ncdta->nc_no<br>$linkPDF<input type='hidden' name='uniq_slno[]' id='uniq_slno' value='".$list->uniq_slno."'/></td>
//                                               <td>$list->audit_id</td>
//                                               <td>$typename</td>
//                                                <td>".$location."</td>
//                                               <td>".$deptname."</td>
//                                               <td>$ncdta->requirement</td>
//                                               <td>$ncdta->failure</td>
//                                               <td>$ncdta->evidence</td>
//                                               <td>$date</td>
//                                                <td>$pro_date_view</td>
//                                               <td>".$auditor."</td>
//                                               <td>".$this->employeedetails->getName($list->deligate)."</td>
//                                               <td $color>$nc_status</td>";
//                            $j++;
//                           }
//                         $i++;
//                      }




    $nc_list = $this->audit_model->getNCPendingData();
    //print_r(count($nc_list));
    $j = 1;
    foreach ($nc_list as $ncdta) {

      $linkPDF = "<a href='" . base_url() . "index.php/audit/sdpdf/$ncdta->uniq_slno/$ncdta->nc_no'>PDF</a>";

      $typename = $this->utilities->getConditionData(array(
        'table' => 'audit_type_master',
        'field' => 'type_name',
        'required_field' => 'type_name'
        ,
        'condition' => ' and `type_id`="' . $ncdta->audit_type_id . '" '
      ));

      $deptname = $this->employeedetails->getDeptName($ncdta->audit_dept);
      $location = $this->employeedetails->getLocation($ncdta->audit_dept);

      $date = date("d-F-y", strtotime($ncdta->audit_act_date));

      $nc_status = '';
      $color = "";
      if ($ncdta->nc_sts == '1' || $ncdta->nc_sts == '0') {
        $nc_status = "Open";
      }
      if ($ncdta->nc_sts == '2') {
        $nc_status = "Closed";
      }
      if ($this->input->post('nc_sts') == '3') {
        $nc_status = "Cancelled";
      }

      if ($ncdta->secondary != '0') {
        $auditor = $this->employeedetails->getName($ncdta->auditor_empcode) . ",<br>" . $this->employeedetails->getName($ncdta->secondary);
      } else {
        $auditor = $this->employeedetails->getName($ncdta->auditor_empcode);
      }

      $pro_date = $this->utilities->getConditionData(array(
        'table' => 'audit_deligate_action',
        'field' => 'pro_date_comp',
        'required_field' => 'pro_date_comp'
        ,
        'condition' => ' and `nc_no`="' . $ncdta->nc_no . '" '
      ));

      if ($pro_date != '0000-00-00') {
        $pro_date = date("d-F-y", strtotime($pro_date));
      } else {
        $pro_date = "";
      }
      if ($this->input->post("nc_sts") == "3") {
        $pro_date_view = "";
      } else {
        $pro_date_view = $pro_date;
      }

      $list_display .= "<tr>
                                              <!--<td>" . $j . "<br>
                                               
                                              </td>-->
                                               <td>$ncdta->nc_no<br>$linkPDF <input type='hidden' name='uniq_slno[]' id='uniq_slno' value='" . $ncdta->uniq_slno . "'/></td>
                                               <td>$ncdta->audit_id</td>
                                               <td>$typename</td>
                                                <td>" . $location . "</td>
                                               <td>" . $deptname . "</td>
                                               <td>$ncdta->requirement</td>
                                               <td>$ncdta->failure</td>
                                               <td>$ncdta->evidence</td>
                                               <td>$date</td>
                                                <td>$pro_date_view</td>
                                               <td>" . $auditor . "</td>
                                               <td>" . $this->employeedetails->getName($ncdta->deligate) . "</td>
                                               <td $color>$nc_status</td>";
      $j++;



    }





    //print_r($list_display);
    // exit;
    $arr['data'] = $list_display;
    $this->load->view('header', $data);
    $this->load->view('title', $titleData);
    $this->load->view('inbox/audit_pending_view', $arr);
    $this->load->view('footer');

  }

}

?>