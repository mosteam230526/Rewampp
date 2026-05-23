<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Planning extends CI_Controller {
/**
 * ark Admin Panel for Codeigniter
 * Author: Abhishek R. Kaushik
 * downloaded from http://devzone.co.in
 *
 */
    public function __construct() {
        parent::__construct();

          $this->load->model('employeedetails',"",true);
          $this->load->model('inbox/leavedetails',"",true);
          $this->load->model('inbox/nns_details',"",true);
          $this->load->model('inbox/maintainace_model',"",true);
          $this->load->model('inbox/pahr_model',"",true);
          $this->load->model('inbox/qms_model',"",true);
          $this->load->model('inbox/planningmodel',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
//         if (!$this->session->userdata("user_id")) {
//            redirect('admin/home');
//        }
    }

    public function index() {


        $data['title']="Planning";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
       $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $titleData['title']="Planning";
        $arr['page'] = 'Planning';
        $user_id=$this->session->userdata("user_id");
        //$user_id="903916";
         $getDetails=$this->planningmodel->planning_hodapproval_list($user_id);
         $arr['records']=@count($getDetails);
        $tr="";$i=1;
        foreach($getDetails as $details)
        {


            $getSubDetails=$this->planningmodel->getSubDetails($details->uniq_slno,'0');
     
        $i=1;
         $subtr="";
        foreach($getSubDetails as $subdetails)
        {
            $priority="";
            if($subdetails->priority=='0'){
                $priority="Normal";
            }else{
                $priority="High";
            }
            $subtr="<table border='1' style='position:absolute;background-color:#A9A9A9;font-size:12px;'>
                          <tr><th>Code</th><th>Description</th><th>PO</th>
                          <th>Long Text Qty</th><th>Priority</th>
                          <th>Project</th><th>Reason</th></tr>
                          <tr>
                <td>".$subdetails->material."</td>
                <td>".$this->utilities->getShortText($subdetails->material)."</td>
                <td>".$subdetails->po."</td>
                <td>".$subdetails->qty."</td>
                <!--<td>".$this->utilities->getDateFormat($subdetails->targetdate,"-","-")."</td>-->
               <td>".$priority."</td>
                <td>".$subdetails->project."</td>
                <td>".$subdetails->usr_resn."</td>              
                </tr></table>";
            $i++;
        }



                  $disbled='';
          $approve_status='<input type="radio" value="1" title="Approve" onClick="getReasonBox('.$i.',1)" name="approve'.$i.'" '.$disbled.'>
                    <input type="radio" value="2"  title="Reject" onClick="getReasonBox('.$i.',2)" name="approve'.$i.'" '.$disbled.'>
                        <!--<br><textarea id="hod_remarks'.$i.'" name="hod_remarks'.$i.'" ></textarea>-->';




            $tr.='<tr>
                 <input type="hidden" name="records" value="'.$arr['records'].'" style="width:20px" readonly >
                     <input type="hidden" name="ack'.$i.'" value="'.$details->uniq_slno.'" style="width:20px" readonly >
                <td>'.$details->uniq_slno.'
                   <!--<br><a  id="histroy_view'.$i.'" onmouseover="history('.$i.')" onmouseout="mouseouthistory('.$i.')" ><i>View</i></a>--><div class="histroy" id="histroy'.$i.'" >'.$subtr.'</div>
                        </td>
                <td>'.$details->empcode.'</td>
                <td>'.$this->employeedetails->getName($details->empcode).'</td>
                <td>'.$this->utilities->getDateFormat($details->ntry_date,"-","-").'</td>
                <td>'.$details->ntry_time.'
                    
                    </td>
                <td><a href="'.base_url().'index.php/inbox/planning/planning_hodapproval/'.$details->uniq_slno.'">Edit</a></td>
                </tr>';
            $i++;
        }
        $arr['tr']=$tr;

        $this->load->view('header',$data);
        $this->load->view('title',$titleData);
        $this->load->view('inbox/planning_view',$arr);
        $this->load->view('footer');


    }


        function planning_hodapproval()
    {
        $data['title']="Planning Approaval Details";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

//        $getemp=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
//        $this->session->set_userdata("user_id",$getemp);

        $titleData['title']="Planning Approaval Details";
        $this->load->view('title',$titleData);

        $nav_tools['session']=$this->session->userdata("user_id");
        $nav_tools['md5_sess']=$this->employeedetails->getMd5FromEmp($this->session->userdata("user_id"));

        $uniq_slno=$this->uri->segment(4);
        $getDetails=$this->planningmodel->getDetails($uniq_slno);
        $nav_tools['empcode']=$getDetails['empcode'];
        $nav_tools['empname']=$this->employeedetails->getName($getDetails['empcode']);
        $nav_tools['dept']=$this->employeedetails->getDept($getDetails['empcode']);
        $nav_tools['design']=$this->employeedetails->getDesignation($getDetails['empcode']);
        $nav_tools['planning_att']='<a  href="'.base_url().'index.php/planning/downloadfile/'.$uniq_slno.'">'.$getDetails['planning_att'].'</a>';
        $getSubDetails=$this->planningmodel->getSubDetails($uniq_slno,'0');
        $nav_tools['tr']="";
        $i=1;
        foreach($getSubDetails as $subdetails)
        {
            $priority="";
            if($subdetails->priority=='0'){
                $priority="Normal";
            }else{
                $priority="High";
            }
            $nav_tools['tr'].="<tr><td><input type='hidden' name='slno".$i."' id='slno".$i."' value='".$subdetails->slno."'>".$i."</td>
                <td>".$subdetails->material."</td>
                <td>".$this->utilities->getShortText($subdetails->material)."</td>
                <td>".$subdetails->po."</td>
                <td>".$subdetails->qty."</td>
                <!--<td>".$this->utilities->getDateFormat($subdetails->targetdate,"-","-")."</td>-->
               <td>".$priority."</td>
                <td>".$subdetails->project."</td>
                <td><textarea id='usr_resn".$i."' name='usr_resn".$i."' required>".@$subdetails->usr_resn."</textarea></td>
                <td>
                <select name='hod_aprl_sts".$i."' id='hod_aprl_sts".$i."' onclick='getRejectRmks(".$i.")'><option value=''>--SELECT--</option><option value='1'>Approve</option><option value='2'>Reject</option></select>
                <textarea name='hod_resn".$i."' id='hod_resn".$i."' style='display:none;'></textarea>
                    </td>
                </tr>";
            $i++;
        }
        $nav_tools['cnt']=$i-1;
        $this->load->view('inbox/planning_hodapproval',$nav_tools);
        $this->load->view('footer', $nav_tools);
    }

   function planning_hod_sts()
    {
        //$uniq_slno=$this->uri->segment(3);
        $cnt=$this->input->post('cnt');
        for($i=1;$i<=$cnt;$i++){
            $hod_aprl_sts=$this->input->post('hod_aprl_sts'.$i);
            if($hod_aprl_sts!=''){
                $status='';
                if($hod_aprl_sts=='1'){
                    $status='1';
                }else{
                    $status='3';
                    $to=$this->employeedetails->getMailId($this->input->post('empcode1'));
                    $from=$this->employeedetails->getMailId($this->input->post('session'));
                    $subject="Reject on PRS raised";
                    $bcc="";
                    $body="<html><body>Dear Associate,<br>&nbsp;&nbsp;";
                    $body.=" Alert on PRS is rejected for below comments <br>".@$this->input->post('hod_resn'.$i);
                    //$getemp=$this->employeedetails->getMd5FromEmp($this->input->post('empcode1'));
                    //$body.=" Please click <a href='".base_url()."index.php/planning/planning_user_list/".$getemp."'>here</a> to update";
                    $body.="<br><br>Regards,<br><i>".$this->employeedetails->getName($this->input->post('session'))."</i>";
                    $cc="";

                    if(base_url()=="http://192.168.0.27/rewamp/"){
        $from=$this->employeedetails->getMailId($user_id);
        $to=$this->employeedetails->getMailId('903916');
        $cc="";
        $bcc="";
        }


                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);

                    $sendmail=$this->utilities->sendingmail($mailArray);
                }
                $array=array('hod_aprl_sts'=>$hod_aprl_sts,
                    'hod_date'=>date('Y-m-d'),
                    'hod_time'=>date('H:i:s'),
                    'hod_resn'=>@$this->input->post('hod_resn'.$i),
                    'usr_resn'=>@$this->input->post('usr_resn'.$i),
                    'status'=>$status);
                //print_r($array);
                $uniq_slno=$this->input->post('slno'.$i);
                $this->planningmodel->planning_update($array,$uniq_slno,'planning_sub_details');
                //unset($uniq_slno);
            }
        }
       // $this->planningmodel->planning_update($array,$uniq_slno,'planning_sub_details');

       redirect('inbox/planning/index/');
    }

       function setApprove()
    {

//print_r($_POST);
//exit;
        $records=$this->input->post('records');
        $user_id=$this->session->userdata("is_admin_login");


        $approve_status='';
        for($i=1;$i<=$records;$i++)
        {

        $approve_status=$this->input->post('approve'.$i);
        if($approve_status!=''){
         if($approve_status=='1'){
                    $status='1';
                }else{
                    $status='3';
                }
          $array=array('hod_aprl_sts'=>$approve_status,
                    'hod_date'=>date('Y-m-d'),
                    'hod_time'=>date('H:i:s'),
                    'status'=>$status);
           $uniq_slno=$this->input->post('ack'.$i);
           //print_r($array);
          //echo $ack;
           $this->planningmodel->planning_update($array,$uniq_slno,'planning_sub_details');
        }
                
     }
        


    }


}

?>
