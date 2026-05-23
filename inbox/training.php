<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Training extends CI_Controller {
/**
 * ark Admin Panel for Codeigniter
 * Author: Abhishek R. Kaushik
 * downloaded from http://devzone.co.in
 *
 */
    public function __construct() 
    {
        parent::__construct();

          $this->load->model('employeedetails',"",true);
          $this->load->model('inbox/leavedetails',"",true);
          $this->load->model('inbox/nns_details',"",true);
          $this->load->model('inbox/maintainace_model',"",true);
          $this->load->model('inbox/pahr_model',"",true);
          $this->load->model('inbox/qms_model',"",true);
          $this->load->model('inbox/planningmodel',"",true);
          $this->load->model('inbox/trainingmodel',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
    }

    public function index() 
    {
        //echo "124";exit;
        $data['title']="Training";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();


        $arr['page'] = 'Training';

        $user_id=$this->session->userdata("user_id");
        $reports=$this->trainingmodel->getMosNominatedApproval($user_id);
    // echo $this->db->last_query();exit;
        //print_r($reports);exit;

        $arr['records']=@count($reports);
        $reportAttendanceDisplay="";$j=1;
        foreach($reports as $nomAttendance)
        {
            //echo $nomAttendance->pre_test_per;exit;
            $event_end_date=$this->trainingmodel->getConditionData(array('table'=>'training_event_ntry',
                'field'=>'end_date','required_field'=>'end_date'
                ,'condition'=>' and event_id="'.$nomAttendance->event_id.'" and `feedback_necessary`=1'));
                $eval=$this->trainingmodel->getConditionData(array('table'=>'training_event_ntry',
                'field'=>'training_eval','required_field'=>'training_eval'
                ,'condition'=>' and event_id="'.$nomAttendance->event_id.'" '));
                $evalution_through='';
                if($eval==3){
                    $evalution_through='Practical';
                }else{
                    $evalution_through='Oral';
                }
                // if($eval==2){
                //     $evalution_through='Test';
                // }else if($eval==3){
                //     $evalution_through='Practical';
                // }else{
                //     $evalution_through='Oral';
                // }
            $days_diff=$this->trainingmodel->getConditionQuery(array('query'=>'select datediff("'.date('Y-m-d').'","'.$event_end_date.'") as days_diff ',
                'field'=>'days_diff'));
            $status=$this->utilities->getConditionData(array('table'=>'training_nominees_attendance',
                                            'field'=>'status','required_field'=>'status'
                                            ,'condition'=>' and `event_id`="'.$nomAttendance->event_id.'" and  `nominee`="'.$nomAttendance->nominee.'" '));
            $check_db=$this->db->query("select * from `user_master` where `empcode`='".$nomAttendance->nominee."'  and `crnt_sts`=1 ");
            $check_num=$check_db->num_rows();
            if($check_num!="" && $check_num!="0" &&  $days_diff>=15 && $status=="P"){
                $reportAttendanceDisplay.='<tr>';
                $reportAttendanceDisplay.='<td rowspan="3">'.$this->utilities->getDateFormat($nomAttendance->date,"-","-").'&nbsp;</td>';
                $reportAttendanceDisplay.='<td rowspan="3">'.$this->trainingmodel->getCourseName($this->trainingmodel->getCourseId($nomAttendance->event_id)).'&nbsp;</td>
               ';
               
                $reportAttendanceDisplay.='<td rowspan="3" title="'.$nomAttendance->nominee.','.$this->employeedetails->getDesignation($nomAttendance->nominee).','.$this->employeedetails->getDept($nomAttendance->nominee).'">'.$this->employeedetails->getName($nomAttendance->nominee).'&nbsp;
                    <input type="hidden" name="nominee'.$j.'" id="nominee'.$j.'" value="'.$nomAttendance->nominee.'" readonly>
                    <input type="hidden" name="records" value="'.$arr['records'].'" style="width:20px" readonly >
                    <input type="hidden" name="date'.$j.'" value="'.$nomAttendance->date.'" style="width:20px" readonly >
                    <input type="hidden" name="event_id'.$j.'" value="'.$nomAttendance->event_id.'" style="width:20px" readonly >
                        </td>
                        
                        <td colspan="2" ><b>Please Evaluate through</b></td>
                        <td colspan="2" style="color:green"><b>'.$evalution_through.'</b></td>';
                        
                        // if($eval==2){
                        //     $reportAttendanceDisplay.=' <td colspan="2" style="color:green"><b>pre_test score(%)</td>
                        // <td colspan="2" style="color:green"><b>post_test score(%)</td>';
                        // }
                        $reportAttendanceDisplay.='</tr>
                        <tr>
                    <td colspan="2">The degree to which the training met the objectives</td>
                    <td colspan="2"><select name="training_objectives'.$j.'" id="training_objectives'.$j.'" onchange="getOverAllGrading('.$j.')" style="width:50px;" >
                    <option value="">--</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    </select></td>';
                    // if($eval==2){
                    //     $reportAttendanceDisplay.='
                    //     <td colspan="2" style="color:black"><b>'.$nomAttendance->pre_test_per.'</td>
                    // <td colspan="2" style="color:black"><b>'.$nomAttendance->post_test_per .'</td>';
                    // }
                    
                $reportAttendanceDisplay.='</tr>
               
                    <tr>

                    <td colspan="2">The degree to which the trainee has used the skills learnt</td>
                    <td colspan="2"><select name="training_skill_learnt'.$j.'" id="training_skill_learnt'.$j.'" onchange="getOverAllGrading('.$j.')"  style="width:50px;" >
                    <option value="">--</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    </select></td>';
                    // if($eval==2){
                    //     $reportAttendanceDisplay.='
                    //     <td colspan="2" style="color:black"><b>'.$nomAttendance->pre_test_per.'</td>
                    // <td colspan="2" style="color:black"><b>'.$nomAttendance->post_test_per .'</td>';
                    // }
                    $reportAttendanceDisplay.='</tr>
                    </tr>
                    <tr>
                    <td colspan="3"></td>
                    <td colspan="2">&nbsp;<b>Overall effectiness of the trianing program:</b></td>
                    <td colspan="2">&nbsp;<span id="display_status'.$j.'"></span></td>
                    <!-- <td colspan="3"></td> -->
                    </tr>';
                    
                    
                $j++;
            }
        }
 
        $arr['tr']=$reportAttendanceDisplay;
        $arr['records']=$j;
        $this->load->view('header',$data);
        $this->load->view('inbox/training_view',$arr);
        $this->load->view('footer');
    }

    function setApprove()
    {
        $records=$this->input->post('records');
        $user_id=$this->session->userdata("user_id");

        for($i=1;$i<=$records;$i++)
        {
            $training_objectives=$this->input->post('training_objectives'.$i);
            $training_skill_learnt=$this->input->post('training_skill_learnt'.$i);
            $eventId=$this->input->post('event_id'.$i);
            $nominee=$this->input->post('nominee'.$i);
            $date=$this->input->post('date'.$i);
            //echo $date;exit;

            if($training_objectives!=''){
                $overall='';
                if($training_objectives>=3 ){
                    $overall='1';
		}else{
                    $overall='2';
		}
                $data=array('training_objectives'=>$training_objectives,
                    'training_skill_learnt'=>$training_skill_learnt,
                    'overall'=>$overall,
                    'approved_by'=>$user_id,
                    'approved_date'=>date('Y-m-d'));

                $mail_array=array('event_id'=>$eventId,'nominee'=>$nominee,'overall'=>$overall,'approved_by'=>$user_id,
                         'approved_date'=>date('Y-m-d'),'date'=>$date);

                $this->evalution_mail($mail_array);
                $this->trainingmodel->update(array('table'=>'training_nominees_ntry',
                    'update_data'=>$data,
                    'update_condition'=>array('event_id'=>$eventId,
                        'nominee'=>$this->input->post('nominee'.$i))));
                        // echo $this->db->last_query();exit;
            }
        }
        redirect('inbox/training/index');
    }

    function evalution_mail($array)
    {
        if($array['overall']=='1'){
            $overall="Satisfy";
        }else{
            $overall="Repeat";
        }
        $body='';
        $body.='<html><body  >';
        $body.='<i>Dear Associate,</i><br />';
        $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
                <thead>
                <tr>
                <th>Event Name</th>
                <th>Event Date</th>
                <th>Nominee</th>
                <th>Rating</th>
                <th>Approved By</th>
                <th>Approved Date</th>
                </tr></thead>
                <tr>
                <td>'.$this->trainingmodel->getCourseName($this->trainingmodel->getCourseId($array['event_id'])).'</td>
                <td>'.$array['date'].'</td>
                <td>'.$this->employeedetails->getName($array['nominee']).'</td>
                <td>'.$overall.'</td>
                <td>'.$this->employeedetails->getName($array['approved_by']).'</td>
                <td>'.$array['approved_date'].'</td>
                </tr></table>';
        $body.='<br><br>Regards,<br>';
        $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
        $body.='</body></html>';
        $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));
  
        if(base_url()=="http://192.168.140.5/rewamp/"){
            $to=$this->employeedetails->getMailId('902465');
            $cc='';
            $bcc=$this->employeedetails->getMailId('903916');
        }else{
            $to=$this->employeedetails->getMailId('902465');
            $cc='';
            $bcc=$this->employeedetails->getMailId('903916');
            $bcc="";
        }
        $subject='Evalution Mail';
        $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
        $this->utilities->sendingmail($mailArray);
        unset($to,$cc,$bcc,$subject,$body);
    }

    public function upender() 
    {
        $data['title']="Training";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $arr['page'] = 'Training';

        $user_id=$this->session->userdata("user_id");
        $reports=$this->trainingmodel->getMosNominatedApproval($user_id);

        $arr['records']=@count($reports);
        $reportAttendanceDisplay="";$j=1;
        foreach($reports as $nomAttendance)
        {
            $event_end_date=$this->trainingmodel->getConditionData(array('table'=>'training_event_ntry',
                'field'=>'end_date','required_field'=>'end_date'
                ,'condition'=>' and event_id="'.$nomAttendance->event_id.'" '));
            $days_diff=$this->trainingmodel->getConditionQuery(array('query'=>'select datediff("'.date('Y-m-d').'","'.$event_end_date.'") as days_diff ',
                'field'=>'days_diff'));
            $check_db=$this->db->query("select * from `user_master` where `empcode`='".$nomAttendance->nominee."'  and `crnt_sts`=1 ");
            $check_num=$check_db->num_rows();
            if($check_num!="" && $check_num!="0" &&  $days_diff>=15 ){
                $reportAttendanceDisplay.='<tr>';
                $reportAttendanceDisplay.='<td rowspan="3">'.$this->utilities->getDateFormat($nomAttendance->date,"-","-").'&nbsp;</td>';
                $reportAttendanceDisplay.='<td rowspan="3">'.$this->trainingmodel->getCourseName($this->trainingmodel->getCourseId($nomAttendance->event_id)).'&nbsp;</td>';
                $reportAttendanceDisplay.='<td rowspan="3" title="'.$nomAttendance->nominee.','.$this->employeedetails->getDesignation($nomAttendance->nominee).','.$this->employeedetails->getDept($nomAttendance->nominee).'">'.$this->employeedetails->getName($nomAttendance->nominee).'&nbsp;
                    <input type="hidden" name="nominee'.$j.'" id="nominee'.$j.'" value="'.$nomAttendance->nominee.'" readonly>
                    <input type="hidden" name="records" value="'.$arr['records'].'" style="width:20px" readonly >
                    <input type="hidden" name="date'.$j.'" value="'.$nomAttendance->date.'" style="width:20px" readonly >
                    <input type="hidden" name="event_id'.$j.'" value="'.$nomAttendance->event_id.'" style="width:20px" readonly >
                    </td>
                    <td colspan="2">The degree to which the training met the objectives</td>
                    <td colspan="2"><select name="training_objectives'.$j.'" id="training_objectives'.$j.'" onchange="getOverAllGrading('.$j.')" style="width:50px;" >
                    <option value="">--</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    </select></td>';
                $reportAttendanceDisplay.='</tr>
                    <tr>
                    <td colspan="2">The degree to which the trainee has used the skills learnt</td>
                    <td colspan="2"><select name="training_skill_learnt'.$j.'" id="training_skill_learnt'.$j.'" onchange="getOverAllGrading('.$j.')"  style="width:50px;" >
                    <option value="">--</option>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5">5</option>
                    </select></td>
                    </tr>
                    <tr>
                    <td colspan="2">&nbsp;<b>Overall effectiness of the trianing program:</b></td>
                    <td colspan="2">&nbsp;<span id="display_status'.$j.'"></span></td>
                    </tr>';
                $j++;
            }
        }
        $arr['tr']=$reportAttendanceDisplay;
        $this->load->view('header',$data);
        $this->load->view('inbox/training_view',$arr);
        $this->load->view('footer');
    }
}
?>