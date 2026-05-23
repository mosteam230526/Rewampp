<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of calibration
 *
 * @author bg903916
 */
class Calibration extends CI_Controller
{
    //put your code here
    function __construct()
    {
        parent::__construct();
        $this->load->model('employeedetails',"",true);
        $this->load->model('calibrationmodel',"",true);
        
        $this->load->helper(array('form'));
        $this->load->library('session');
        $this->load->library('navigationmenu');
        $this->load->library('javascript');
        $this->load->library('pagination');
        $this->load->library('table');
        $this->load->library('dbtables');
        $this->load->library('utilities');
        $this->load->helper('file');
        $this->load->helper('download');
        $this->load->library('upload');
        $this->load->helper('pdf_helper');
    }
    
    function index()
    {
        $data['title']="Calibation Instrument Master";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

        $titleData['tittleDisplay']="";
        $this->load->view('title',$titleData);
        
        $nav_tools['navigation_tabs']="";
        $nav_tools['guage']=$this->utilities->selectionBox(
                array('select_name'=>'guage',
                    'select_id'=>'guage',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'calib_gauge_master'),
                    'table_fields'=>array(array('calib_gauge_master','gua_id'),
                        array('calib_gauge_master','guage')),
                    'default_condition'=>'calib_gauge_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('calib_gauge_master','guage','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('','')),
                    'select_options_status'=>false,
                    'debug'=>false));
        $nav_tools['inst_type']=$this->utilities->selectionBox(
                array('select_name'=>'inst_type',
                    'select_id'=>'inst_type',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'calib_instr_mstr'),
                    'table_fields'=>array(array('calib_instr_mstr','ins_id'),
                        array('calib_instr_mstr','instrument')),
                    'default_condition'=>'calib_instr_mstr.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('calib_instr_mstr','ins_id','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'select_options_status'=>false,
                    'debug'=>false));
        $nav_tools['response']=$this->utilities->selectionBox(
                array('select_name'=>'response',
                    'select_id'=>'response',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.delete1=0 and `crnt_sts`="1"',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'select_options_status'=>false,
                    'debug'=>false));
        $nav_tools['phy_ava']=$this->utilities->selectionBox(
                array('select_name'=>'phy_ava',
                    'select_id'=>'phy_ava',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'calib_phy_master'),
                    'table_fields'=>array(array('calib_phy_master','pid'),
                        array('calib_phy_master','phy_ava')),
                    'default_condition'=>'calib_phy_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('calib_phy_master','phy_ava','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'select_options_status'=>false,
                    'debug'=>false));
        $this->load->view('calib_instru_master_ntry',$nav_tools);
        $this->load->view('footer');
    }
    
    function InsertData()
    {
        $cal_due_date=date('Y-m-d',strtotime("+".@$this->input->post('period')." months",strtotime(@$this->input->post('cal_date'))));
        $cal_due_date=date('Y-m-d',strtotime("-1 day",strtotime($cal_due_date)));
        $data=array('medha_slno'=>@$this->input->post('medha_slno'),
                    'inst_type'=>@$this->input->post('inst_type'),
                    'make'=>@$this->input->post('make'),
                    'model'=>@$this->input->post('model'),
                    'rec_date'=>$this->utilities->getDateFormat(@$this->input->post('rec_date'),"-","-"),
                    'cal_type'=>@$this->input->post('cal_type'),
                    'desc'=>@$this->input->post('desc'),
                    'asset_no'=>@$this->input->post('asset_no'),
                    'manuf_slno'=>@$this->input->post('manuf_slno'),
                    'po'=>@$this->input->post('po'),
                    'warranty'=>@$this->input->post('warranty'),
                    'adj_pro'=>@$this->input->post('adj_pro'),
                    'certifi'=>@$this->input->post('certifi'),
                    'user_manul'=>@$this->input->post('user_manul'),
                    'ser_manul'=>@$this->input->post('ser_manul'),
                    'accessor'=>@$this->input->post('accessor'),
                    'gauge_type'=>@$this->input->post('guage'),
                    'period'=>@$this->input->post('period'),
                    'response'=>@$this->input->post('response'),
                    'cal_date'=>$this->utilities->getDateFormat(@$this->input->post('cal_date'),"-","-"),
                    'phy_ava'=>@$this->input->post('phy_ava'),
                    'cal_pr_no'=>@$this->input->post('cal_pr_no'),
                    'cal_pr_no_rev'=>@$this->input->post('cal_pr_no_rev'),
                    'sfno'=>@$this->input->post('sfno'),
                    'sfno_rev'=>@$this->input->post('sfno_rev'),
                    'created_by'=>$this->session->userdata("user_id"),'ntry_date'=>date('Y-m-d'),
                    'cal_due_date'=>$cal_due_date);
        $uniq_slno=$this->calibrationmodel->InsertData('calib_details',$data);
        $guage_array=array('ppg_go_req','ppg_go_hi','ppg_go_low','ppg_nogo_req','ppg_nogo_hi','ppg_nogo_low','tprg_go_eff','tprg_go_hi','tprg_go_low','tprg_nogo_eff','tprg_nogo_hi','tprg_nogo_low','aprg_lo_set','aprg_hi_set');
        for($i=0;$i<count($guage_array);$i++)
        {
            if(@$this->input->post($guage_array[$i])!=''){
                $gu_data=array('uniq_slno'=>$uniq_slno,
                            'guage_type'=>$guage_array[$i],
                            'guage_desc'=>@$this->input->post($guage_array[$i]),
                            'createdby'=>$this->session->userdata("user_id"));
                $this->calibrationmodel->InsertData('calib_guage_details',$gu_data);
            }
        }
        redirect('calibration/index/'.$uniq_slno);
    }
    
    function weekmail()
    {
        $date=date('Y-m-d');
        $final_date=date("Y-m-d",strtotime("+7 days",strtotime($date)));
        $query=$this->calibrationmodel->getResponseMail($date,$final_date);        
        foreach($query as $row)
        {
            $qry=$this->calibrationmodel->getMailData($row->response,$date,$final_date);
            $to=$this->employeedetails->getMailId($row->response);
            if($to==''){
                $to=$this->employeedetails->getMailId($this->employeedetails->getMgrId($row->response));
            }
            if(base_url()=='http://192.168.140.5/rewamp/'){
                $to='gangabhavanib@medhaindia.com';
            }
                $from='karunam@medhaindia.com';
                $subject="Weekly Activities Pending With Calibration";
                $body="<html><body>
                <i>Dear Associate,</i><br /></br>
                The below list of Instruments are calibration due with in this week
                </br>
                <table border='1' cellspacing='0'>
                <tr><th>Medha Instrument Sl.No</th><th>Calibration Type</th><th>Description</th><th>Due Date</th><th>Responsible</th></tr>";
            foreach($qry as $r)
            {                
                $body.="<tr><td>".$r->medha_slno."</td><td>".$r->cal_type."</td><td>".$r->desc."</td><td>".$this->utilities->getDateFormat($r->cal_due_date,"-","-")."</td><td>".$this->employeedetails->getName($row->response)."</td></tr>";                    
            }
            $body.="</table>";
//            $body.="<br>Below are the long pending list<br>
//                <table border='1' cellspacing='0' style='color:blue;'>
//                <tr><th>Medha Instrument Sl.No</th><th>Calibration Type</th><th>Description</th><th>Due Date</th><th>Responsible</th></tr>";
//            $qryP=$this->calibrationmodel->getPreviousData($row->response,date('Y-m-d'));
//            foreach($qryP as $rP)
//            {                
//                $body.="<tr><td>".$rP->medha_slno."</td><td>".$rP->cal_type."</td><td>".$rP->desc."</td><td>".$this->utilities->getDateFormat($rP->cal_due_date,"-","-")."</td><td>".$this->employeedetails->getName($row->response)."</td></tr>";                    
//            }
//            $body.="</table>";
            $body.="<br><br>Regards,<br><em>Calibration Team</em>
                </body></html>";
            $cc=$this->employeedetails->getMailId(900529);
            $bcc='gangabhavanib@medhaindia.com';
            $mailArray=array('from'=>$from,
                    'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
                    'body'=>$body);
//            print_r($mailArray);
//            echo "<br><br>";
            $this->utilities->sendingmail($mailArray);
        }
    }
    
    function monthmail()
    {
        $date=date('Y-m-d');
        $final_date=date("Y-m-d",strtotime("+30 days",strtotime($date)));
        $query=$this->calibrationmodel->getResponseMail($date,$final_date);
        foreach($query as $row)
        {
            $to=$this->employeedetails->getMailId($row->response);
            if($to==''){
                $to=$this->employeedetails->getMailId($this->employeedetails->getMgrId($row->response));
            }
            $from='karunam@medhaindia.com';
            $subject="Monthly Activities Pending With Calibration";
            $body="<html><body>
                <i>Dear Associate,</i><br /></br>
                The below list of Instruments are calibration due with in this month
                </br>
                <table border='1' cellspacing='0'>
                <tr><th>Medha Instrument Sl.No</th><th>Calibration Type</th><th>Description</th><th>Due Date</th><th>Responsible</th></tr>";
            $qry=$this->calibrationmodel->getMailData($row->response,$date,$final_date);
            foreach($qry as $r)
            {
                $body.="<tr><td>".$r->medha_slno."</td><td>".$r->cal_type."</td><td>".$r->desc."</td><td>".$this->utilities->getDateFormat($r->cal_due_date,"-","-")."</td><td>".$this->employeedetails->getName($row->response)."</td></tr>";
            }
            $body.="</table>
                    <br><br>Regards,<br><em>Calibration Team</em>
                </body></html>";
            $cc=$this->employeedetails->getMailId(900529);
            $bcc='gangabhavanib@medhaindia.com';
            $mailArray=array('from'=>$from,
                    'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
                    'body'=>$body);
//            print_r($mailArray);
//            echo "<br><br>";
            $this->utilities->sendingmail($mailArray);
        }
    }
    
    function longpendmail()
    {
        $date=date('Y-m-d');
        $query=$this->calibrationmodel->longpendlst($date);
        foreach($query as $row)
        {
            $to=$this->employeedetails->getMailId($row->response);
            if($to==''){
                $to=$this->employeedetails->getMailId($this->employeedetails->getMgrId($row->response));
            }
            $from='karunam@medhaindia.com';
            $subject="Long Activities Pending With Calibration";
            $body="<html><body>
                <i>Dear Associate,</i><br /></br>
                The below list of Instruments are calibration due with long Pending
                </br>
                <table border='1' cellspacing='0'>
                <tr><th>Medha Instrument Sl.No</th><th>Calibration Type</th><th>Description</th><th>Due Date</th><th>Responsible</th></tr>";
            $qryP=$this->calibrationmodel->getPreviousData($row->response,date('Y-m-d'));
            foreach($qryP as $r)
            {
                $body.="<tr><td>".$r->medha_slno."</td><td>".$r->cal_type."</td><td>".$r->desc."</td><td>".$this->utilities->getDateFormat($r->cal_due_date,"-","-")."</td><td>".$this->employeedetails->getName($row->response)."</td></tr>";
            }
            $body.="</table>
                    <br><br>Regards,<br><em>Calibration Team</em>
                </body></html>";
            $cc=$this->employeedetails->getMailId(900529);
            $bcc='gangabhavanib@medhaindia.com';
            $mailArray=array('from'=>$from,
                    'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,
                    'body'=>$body);
//            print_r($mailArray);
//            echo "<br><br>";
            $this->utilities->sendingmail($mailArray);
        }
    }
    
    function adminlist()
    {
        $data['title']="Calibation Instrument Master";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

        $titleData['tittleDisplay']="";
        $this->load->view('title',$titleData);
        
        $nav_tools['tbody']="";$slno=1;
        $weekly_date=date('Y-m-d',strtotime('+ 7day'));
        $getWeeklyData=$this->calibrationmodel->getWeeklyData($weekly_date);
        foreach($getWeeklyData as $details)
        {
            $nav_tools['tbody'].="<tr><td>".$slno."</td>
                <td>".$details->medha_slno."</td>
                <td>".$details->desc."</td>
                <td>".$this->employeedetails->getName($details->created_by)."</td>
                <td>".$this->employeedetails->getDept($details->created_by)."</td>
                <td>".$this->employeedetails->getName($this->employeedetails->getMgrId($details->created_by))."</td>
                <td>".$this->utilities->getDateFormat($details->cal_date,"-","-")."</td>
                <td>".$details->medha_slno."</td>
                </tr>";
            $slno++;
        }
        $this->load->view('calib_admin_list',$nav_tools);
        $this->load->view('footer');
    }
    
    function reports()
    {
        $data['title']="Calibation Instrument Master";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

        $titleData['tittleDisplay']="";
        $this->load->view('title',$titleData);
        
        $month=date('Y-m-d');        
        
        $table="<table><tr><th>Month</th><th>Pending</th></tr>";
        $quater1=date('Y-m-d',strtotime("+1 months",strtotime($month)));        
        $getPending1=$this->calibrationmodel->getPedningLst($month,$quater1);
        $three_months=$this->calibrationmodel->getPedning3Lst($month);
        $six_months=$this->calibrationmodel->getPedning6Lst($month);
        $table.="<tr><td>".date('F-Y',strtotime($month))."</td><td><input type='hidden' name='y[]' value='".date('Y',strtotime($month))."'><input type='hidden' name='m[]' value='".date('m',strtotime($month))."'><input type='hidden' name='month[]' value='".$getPending1."'>".$getPending1."</td></tr>";
        
        $quater2=date('Y-m-d',strtotime("+1 months",strtotime($quater1)));        
        $getPending2=$this->calibrationmodel->getPedningLst($quater1,$quater2);
        $three_months2=$this->calibrationmodel->getPedning3Lst($quater1);
        $table.="<tr><td>".date('F-Y',strtotime($quater1))."</td><td><input type='hidden' name='y[]' value='".date('Y',strtotime($quater1))."'><input type='hidden' name='m[]' value='".date('m',strtotime($quater1))."'><input type='hidden' name='month[]' value='".$getPending2."'>".$getPending2."</td></tr>";
        
        $quater3=date('Y-m-d',strtotime("+1 months",strtotime($quater2)));        
        $getPending3=$this->calibrationmodel->getPedningLst($quater2,$quater3);
        $three_months3=$this->calibrationmodel->getPedning3Lst($quater2);
        $table.="<tr><td>".date('F-Y',strtotime($quater2))."</td><td><input type='hidden' name='y[]' value='".date('Y',strtotime($quater2))."'><input type='hidden' name='m[]' value='".date('m',strtotime($quater2))."'><input type='hidden' name='month[]' value='".$getPending3."'>".$getPending3."</td></tr>";
        
        $quater4=date('Y-m-d',strtotime("+1 months",strtotime($quater3))); 
        $getPending4=$this->calibrationmodel->getPedningLst($quater3,$quater4);
        $getPending4=$getPending4+$three_months;
        $table.="<tr><td>".date('F-Y',strtotime($quater3))."</td><td><input type='hidden' name='y[]' value='".date('Y',strtotime($quater3))."'><input type='hidden' name='m[]' value='".date('m',strtotime($quater3))."'><input type='hidden' name='month[]' value='".$getPending4."'>".$getPending4."</td></tr>";
        
        $quater5=date('Y-m-d',strtotime("+1 months",strtotime($quater4)));        
        $getPending5=$this->calibrationmodel->getPedningLst($quater4,$quater5);
        $getPending5=$getPending5+$three_months2;
        $table.="<tr><td>".date('F-Y',strtotime($quater4))."</td><td><input type='hidden' name='y[]' value='".date('Y',strtotime($quater4))."'><input type='hidden' name='m[]' value='".date('m',strtotime($quater4))."'><input type='hidden' name='month[]' value='".$getPending5."'>".$getPending5."</td></tr>";
        
        $quater6=date('Y-m-d',strtotime("+1 months",strtotime($quater5)));        
        $getPending6=$this->calibrationmodel->getPedningLst($quater5,$quater6);
        $getPending6=$getPending6+$six_months+$three_months3;
        $table.="<tr><td>".date('F-Y',strtotime($quater5))."</td><td><input type='hidden' name='y[]' value='".date('Y',strtotime($quater5))."'><input type='hidden' name='m[]' value='".date('m',strtotime($quater5))."'><input type='hidden' name='month[]' value='".$getPending6."'>".$getPending6."</td></tr>";
 
        $table.="</table>";
        $nav_tools['histab']=$table;
        
        $nav_tools['inst_type']=$this->utilities->selectionBox(
                array('select_name'=>'inst_type',
                    'select_id'=>'inst_type',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'calib_instr_mstr'),
                    'table_fields'=>array(array('calib_instr_mstr','ins_id'),
                        array('calib_instr_mstr','instrument')),
                    'default_condition'=>'calib_instr_mstr.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('calib_instr_mstr','ins_id','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'select_options_status'=>false,'disabled'=>false,
                    'debug'=>false));
        $nav_tools['phy_ava']=$this->utilities->selectionBox(
                array('select_name'=>'phy_ava',
                    'select_id'=>'phy_ava',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'calib_phy_master'),
                    'table_fields'=>array(array('calib_phy_master','pid'),
                        array('calib_phy_master','phy_ava')),
                    'default_condition'=>'calib_phy_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('calib_phy_master','phy_ava','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'select_options_status'=>false,
                    'debug'=>false));
        $nav_tools['dept']="<select name='dept' id='dept'><option value=''>--SELECT--</option>";
        $getUserDept=$this->calibrationmodel->getUserDept();
        foreach($getUserDept as $usr_dept)
        {
            $nav_tools['dept'].="<option value='".$usr_dept->deptcode."'>".$usr_dept->deptname."</option>";
        }
        $nav_tools['dept'].="</select>";
        
              
        $nav_tools['tbody']="";
        
        if(@$this->uri->segment(3)=='show'||@$this->uri->segment(3)=='next'||@$this->uri->segment(3)=='prev'||@$this->uri->segment(3)=='pageselection')
        {
            $records=100;
            $nav_tools['records']=$records;
            $sel=$this->input->post('page');
            $limit=  $this->input->post('limitval');
        
            if($this->uri->segment(3)=='show'){
                $limit=0;$sel='';
            }else if($this->uri->segment(3)=='prev'){        
                $limit=$limit-$records;$sel=$limit/$records;
            }else if($this->uri->segment(3)=='next'){       
                $limit=$limit+$records;$sel=$limit/$records;
            }else if($this->uri->segment(3)=='pageselection'){            
                $limit=$sel*$records;
            }
            
            if($sel==''){
                $nav_tools['sel']=$limit+1;
            }else{            
                $nav_tools['sel']=$sel*$records;
            }
        
            $page=$records;
        
            $post_arr=array('uniq_slno'=>@$this->input->post('uniq_slno'),
                            'medha_slno'=>@$this->input->post('medha_slno'),
                            'response'=>@$this->input->post('response'),
                            'phy_ava'=>@$this->input->post('phy_ava'),
                            'make'=>@$this->input->post('make'),
                            'model'=>@$this->input->post('model'),
                            'dept'=>@$this->input->post('dept'),
                            'inst_type'=>@$this->input->post('inst_type'),
                            'fromdate'=>$this->utilities->getDateFormat(@$this->input->post('fromdate'),"-","-"),
                            'todate'=>$this->utilities->getDateFormat(@$this->input->post('todate'),"-","-"));
            $getReports=$this->calibrationmodel->getReports($post_arr,$records,$limit);
            $slno=1;
            foreach($getReports as $det)
            {
                $edit="";
                if($this->session->userdata("user_id")=='900529'||
                        $this->session->userdata("user_id")=='901830'||
                        $this->session->userdata("user_id")=='900171'||
                        $this->session->userdata("user_id")=='900373'||
                        $this->session->userdata("user_id")=='904942'||
                        $this->session->userdata("user_id")=='700477'||
                        $this->session->userdata("user_id")=='902700'||
                        $this->session->userdata("user_id")=='903916'||
                        $this->session->userdata("user_id")=='902690'){
                    $edit="<a href='".base_url()."index.php/calibration/updateCal/".$det->uniq_slno."'>Edit</a>";
                }
                $nav_tools['tbody'].="<tr>
                    <td>".$slno."</td>
                    <td>".$det->uniq_slno."<br>".$edit."</td>
                    <td>".$this->employeedetails->getName($det->response)."</td>
                    <td>".$det->medha_slno."</td>
                    <!--<td>".$this->calibrationmodel->getInstrument($det->inst_type)."</td>-->
                    <td>".$det->desc."</td>
                    <td>".$det->make."</td>
                    <td>".$det->model."</td>
                    <td>".$this->utilities->getDateFormat($det->cal_date,"-","-")."</td>
                    <td>".$this->utilities->getDateFormat($det->cal_due_date,"-","-")."</td>
                    <td>".$det->cal_type."</td>
                    <td>".$this->calibrationmodel->getPhysical($det->phy_ava)."</td>
                    </tr>";
                $slno++;
            }
            $nav_tools['limit']=$limit;
            $tot=$this->calibrationmodel->record_count('calib_details',$post_arr);
            $nav_tools['tot']=$this->calibrationmodel->record_count('calib_details',$post_arr);                             
            $i=1;
            $nav_tools['selecttot']='<option value="">'.$i.'</option>';
            while($page<$tot)
            {
                if($i==$sel){
                    $nav_tools['selecttot'].="<option value='".$i."' selected='selected'>".($i+1)."</option>";
                }else{
                    $nav_tools['selecttot'].="<option value='".$i."'>".($i+1)."</option>";
                }
                $i++;$page=$page+$records;
            }
            $nav_tools['total']=$i-1;
            $nav_tools['table_cnt']=$tot/$records; 
        }
        
        if(@$this->uri->segment(3)=='shuffle')
        {
            $month=@$this->input->post('month');
            $m=$this->input->post('m');
            $y=$this->input->post('y');
            $total=count($month);
            $ini=0;
            for($c=0;$c<$total;$c++)
            {
                $ini=$month[$c]+$ini;
            }
            $div=$ini/$total;
                    
            $shift=$month[0];
            $shift_y=$y[0];
            for($c=0;$c<$total;$c++)
            {
                if($month[$c]>$div){                    
                    if($shift<$m[$c]){
                        $shift."=>".$m[$c]."=>".$month[$c]."<br>";    
                        $need_to_shu=round($month[$c]-$div,0);
                        $this->calibrationmodel->getShuffle($shift_y."-".$shift,$y[$c]."-".$m[$c],$need_to_shu);
                    }
                }else{
                    $shift=$m[$c];    
                    $shift_y=$y[$c];
                }
            }
        }
        $this->load->view('calib_reports',$nav_tools);
        $this->load->view('footer');
    }
    
    function updateCal()
    {
        $data['title']="Calibation Instrument Master";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

        $titleData['tittleDisplay']="";
        $this->load->view('title',$titleData);
        
        $uniq_slno=$this->uri->segment(3);
        $getData=$this->calibrationmodel->getData($uniq_slno);
        $nav_tools['uniq_slno']=$uniq_slno;
        $nav_tools['guage']=$this->utilities->selectionBox(
                array('select_name'=>'guage',
                    'select_id'=>'guage',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'calib_gauge_master'),
                    'table_fields'=>array(array('calib_gauge_master','gua_id'),
                        array('calib_gauge_master','guage')),
                    'default_condition'=>'calib_gauge_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('calib_gauge_master','guage','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('','')),
                    'selected_value'=>$getData['gauge_type'],'disabled'=>false,
                    'select_options_status'=>false,
                    'debug'=>false));
        $nav_tools['inst_type']=$this->utilities->selectionBox(
                array('select_name'=>'inst_type',
                    'select_id'=>'inst_type',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'calib_instr_mstr'),
                    'table_fields'=>array(array('calib_instr_mstr','ins_id'),
                        array('calib_instr_mstr','instrument')),
                    'default_condition'=>'calib_instr_mstr.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('calib_instr_mstr','ins_id','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$getData['inst_type'],
                    'select_options_status'=>false,'disabled'=>true,
                    'debug'=>false));
        $nav_tools['response']=$this->utilities->selectionBox(
                array('select_name'=>'response',
                    'select_id'=>'response',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.delete1=0 and `crnt_sts`="1"',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$getData['response'],
                    'select_options_status'=>false,
                    'debug'=>false));
        $nav_tools['medha_slno']=$getData['medha_slno'];
        $nav_tools['slno']='';
        $nav_tools['make']=$getData['make'];
        $nav_tools['model']=$getData['model'];
        $nav_tools['rec_date']=$this->utilities->getDateFormat($getData['rec_date'],"-","-");
        $nav_tools['cal_type']=$getData['cal_type'];
        $nav_tools['desc']=$getData['desc'];
        $nav_tools['asset_no']=$getData['asset_no'];
        $nav_tools['manuf_slno']=$getData['manuf_slno'];
        $nav_tools['po']=$getData['po'];
        $nav_tools['warranty']=$getData['warranty'];
        $nav_tools['adj_pro']=$getData['adj_pro'];
        $nav_tools['certifi']=$getData['certifi'];
        $nav_tools['user_manul']=$getData['user_manul'];
        $nav_tools['ser_manul']=$getData['ser_manul'];
        $nav_tools['accessor']=$getData['accessor'];
        $nav_tools['period']=$getData['period'];
        $nav_tools['cal_date']=$this->utilities->getDateFormat($getData['cal_date'],"-","-");
        $nav_tools['phy_ava']=$nav_tools['phy_ava']=$this->utilities->selectionBox(
                array('select_name'=>'phy_ava',
                    'select_id'=>'phy_ava',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'calib_phy_master'),
                    'table_fields'=>array(array('calib_phy_master','pid'),
                        array('calib_phy_master','phy_ava')),
                    'default_condition'=>'calib_phy_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('calib_phy_master','phy_ava','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$getData['phy_ava'],
                    'select_options_status'=>false,
                    'debug'=>false));
        $nav_tools['cal_pr_no']=$getData['cal_pr_no'];
        $nav_tools['cal_pr_no_rev']=$getData['cal_pr_no_rev'];
        $nav_tools['sfno']=$getData['sfno'];
        $nav_tools['sfno_rev']=$getData['sfno_rev'];
        $nav_tools['cal_due_date']=$this->utilities->getDateFormat($getData['cal_due_date'],"-","-");
        $nav_tools['received']=$getData['received'];
        
        $nav_tools['guage_type']=$getData['gauge_type'];
        $getGuageData=$this->calibrationmodel->getGuageData($uniq_slno);
        foreach($getGuageData as $guage)
        {
            $nav_tools[$guage->guage_type]=$guage->guage_desc;
        }
        $this->load->view('calib_instru_master_update',$nav_tools);
        $this->load->view('footer');
    }
    
    function UpdateData()
    {
        $cal_due_date=date('Y-m-d',strtotime("+".@$this->input->post('period')." months",strtotime(@$this->input->post('cal_date'))));
        $cal_due_date=date('Y-m-d',strtotime("-1 day",strtotime($cal_due_date)));
        
        $received='0';
        $phy_ava=@$this->input->post('phy_ava');$calib_date='';
        if(@$this->input->post('phy_ava')=='1'){
            $received='1';$calib_date=date('Y-m-d');
        }
        $update_data=array('period'=>@$this->input->post('period'),
                    'cal_type'=>@$this->input->post('cal_type'),
                    'medha_slno'=>@$this->input->post('medha_slno'),
                    'response'=>@$this->input->post('response'),
                    'cal_date'=>$this->utilities->getDateFormat(@$this->input->post('cal_date'),"-","-"),
                    'phy_ava'=>$phy_ava,'calib_date'=>$calib_date,
                    'cal_pr_no'=>@$this->input->post('cal_pr_no'),
                    'cal_pr_no_rev'=>@$this->input->post('cal_pr_no_rev'),
                    'sfno'=>@$this->input->post('sfno'),
                    'received'=>$received,
                    'sfno_rev'=>@$this->input->post('sfno_rev'),'cal_due_date'=>$cal_due_date,
                    'created_by'=>$this->session->userdata("user_id"));
        $uniq_slno=$this->input->post('uniq_slno');
        $this->calibrationmodel->updateData('calib_details',$uniq_slno,$update_data);
        
        $delete=$this->calibrationmodel->deletedata($uniq_slno);
        $guage_array=array('ppg_go_req','ppg_go_hi','ppg_go_low','ppg_nogo_req','ppg_nogo_hi','ppg_nogo_low','tprg_go_eff','tprg_go_hi','tprg_go_low','tprg_nogo_eff','tprg_nogo_hi','tprg_nogo_low','aprg_lo_set','aprg_hi_set');
        for($i=0;$i<count($guage_array);$i++)
        {
            if(@$this->input->post($guage_array[$i])!=''){
                $gu_data=array('uniq_slno'=>$uniq_slno,
                            'guage_type'=>$guage_array[$i],
                            'guage_desc'=>@$this->input->post($guage_array[$i]),
                            'createdby'=>$this->session->userdata("user_id"));
                $this->calibrationmodel->InsertData('calib_guage_details',$gu_data);
            }
        }
        
        redirect('calibration/reports');
    }
    
    function userlst()
    {
        $data['title']="Calibation Instrument Master";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();

        $this->load->view('header',$data);

        $titleData['tittleDisplay']="";
        $this->load->view('title',$titleData);
        
        $nav_tools['tr']="";
        $getUsrLst=$this->calibrationmodel->getUsrLst($this->session->userdata("user_id"));
        foreach($getUsrLst as $lst)
        {
            $nav_tools['tr'].="<tr>
                <td><input type='hidden' name='uniq_slno[]' value='".$lst->uniq_slno."'>".$lst->medha_slno."</td>
                <td>".$lst->desc."</td>
                <td>".$lst->make."</td>
                <td>".$lst->model."</td>
                <td>".$this->utilities->getDateFormat($lst->cal_date,"-","-")."</td>
                <td>".$this->utilities->getDateFormat($lst->cal_due_date,"-","-")."</td>
                <td><select name='phy_ava[]'><option value=''>--SELECT--</option><option value='1'>Calibration</option></select></td>
                </tr>";
        }
        
        $this->load->view('calib_usr_lst',$nav_tools);
        $this->load->view('footer');
    }
    
    function updateUsr()
    {
        $phy_ava=$this->input->post('phy_ava');
        $uniq_slno_arr=$this->input->post('uniq_slno');
        for($i=0;$i<count($phy_ava);$i++)
        {
            if($phy_ava[$i]!='')
            {
                $update_data=array('phy_ava'=>@$phy_ava[$i],
                    'response_date'=>date('Y-m-d'));
                $uniq_slno=$uniq_slno_arr[$i];
                $this->calibrationmodel->updateData('calib_details',$uniq_slno,$update_data);
            }
        }
        redirect('calibration/userlst');
    }
    
    function kpi()
    {
        $fromdate=$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-");
        $todate=$this->utilities->getDateFormat($this->input->post('todate'),"-","-");
        $getData=$this->calibrationmodel->getKPIUsrData($fromdate,$todate);
        
        $this->load->library("PHPExcel");
        $phpExcel = new PHPExcel();
        $prestasi = $phpExcel->setActiveSheetIndex(0);
        //merger
        $phpExcel->getActiveSheet()->mergeCells('A1:F1');
        //manage row hight
        $phpExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);

        $styleArray = array('alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                                                 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,),);
        $phpExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
        $phpExcel->getActiveSheet()->getStyle('A1:F1')->applyFromArray($styleArray);

        //border
        $styleArray1 = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));

        //background
        $styleArray12 = array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => 'FFEC8B',),),);

        //freeepane
        $phpExcel->getActiveSheet()->freezePane('A3');
        
        $phpExcel->getActiveSheet()->getColumnDimension('A')->setWidth(5);
        $phpExcel->getActiveSheet()->getColumnDimension('B')->setWidth(5);
        $phpExcel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('D')->setWidth(8);
        $phpExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('F')->setWidth(8);
        
        $prestasi->setCellValue('A1', 'Calibration User Summary');
        $phpExcel->getActiveSheet()->getStyle('A2:F2')->applyFromArray($styleArray);
        $phpExcel->getActiveSheet()->getStyle('A2:F2')->applyFromArray($styleArray1);
        $phpExcel->getActiveSheet()->getStyle('A2:F2')->applyFromArray($styleArray12);
        $prestasi->setCellValue('A2', 'Slno');
        $prestasi->setCellValue('B2', 'Medha Instrument Sl.No');
        $prestasi->setCellValue('C2', 'Description');
        $prestasi->setCellValue('D2', 'Response');
        $prestasi->setCellValue('E2', 'GL/HOD');
        $prestasi->setCellValue('F2', 'No.of Days delay to replay calibration');
        
        $no=0;
        $rowexcel = 2;$slno=1;
        foreach($getData as $det)
        {
            $no++;
            $rowexcel++;
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':K'.$rowexcel)->applyFromArray($styleArray);
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':K'.$rowexcel)->applyFromArray($styleArray1);
            
            $calib_date=$det->calib_date;
            $response_date=$det->response_date;
            $getdateDiff=$this->calibrationmodel->getdateDiff($calib_date,$response_date);
            
            $prestasi->setCellValue('A'.$rowexcel, $slno);
            $prestasi->setCellValue('B'.$rowexcel, $det->medha_slno);
            $prestasi->setCellValue('C'.$rowexcel, $det->desc);
            $prestasi->setCellValue('D'.$rowexcel, $this->employeedetails->getName($det->response));
            $prestasi->setCellValue('E'.$rowexcel, $this->employeedetails->getName($this->employeedetails->getMgrId($det->response)));
            $prestasi->setCellValue('F'.$rowexcel, $getdateDiff);
            $slno++;
        }
        
        $prestasi->setCellValue('A'.$slno, 'Calibration Summary');
        $phpExcel->getActiveSheet()->mergeCells('A'.$slno.':F'.$slno);
        $getLstData=$this->calibrationmodel->getKPICalData($fromdate,$todate);
        foreach($getLstData as $detk)
        {
            $no++;
            $rowexcel++;
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':K'.$rowexcel)->applyFromArray($styleArray);
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':K'.$rowexcel)->applyFromArray($styleArray1);
            
            $calib_date=$det->calib_date;
            $cal_due_date=$det->cal_due_date;
            $getdateCDiff=$this->calibrationmodel->getdateDiff($calib_date,$cal_due_date);
            
            $prestasi->setCellValue('A'.$rowexcel, $slno);
            $prestasi->setCellValue('B'.$rowexcel, $detk->medha_slno);
            $prestasi->setCellValue('C'.$rowexcel, $detk->desc);
            $prestasi->setCellValue('D'.$rowexcel, $this->employeedetails->getName($detk->response));
            $prestasi->setCellValue('E'.$rowexcel, $this->employeedetails->getName($this->employeedetails->getMgrId($detk->response)));
            $prestasi->setCellValue('F'.$rowexcel, $getdateCDiff);
            $slno++;
        }
        
        $prestasi->setTitle('Tracker Summary');
        
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"Calibration.xls\"");
        header("Cache-Control: max-age=0");
        $objWriter = PHPExcel_IOFactory::createWriter($phpExcel, "Excel5");
        $objWriter->save("php://output");
    }
}
?>
