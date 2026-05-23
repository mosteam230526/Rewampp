<?php
if(!defined('BASEPATH'))exit('No direct script access allowed');
class Ncmodule extends CI_Controller{

    function  __construct() {
        parent::__construct();
        $this->load->model('employeedetails',"",true);
        $this->load->helper(array('form'));
        $this->load->library('session');
        $this->load->library('navigationmenu');
        $this->load->library('utilities');
        $this->load->library('javascript');
        $this->load->library('table');
        $this->load->helper('text');
        $this->load->library('upload');
        $this->load->model('ncmodule_model');
        $this->load->model('associatemodel');
        if(!$this->session->userdata("user_id")){
            redirect(base_url());
        }

    }

    function index(){
        $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

        $titleData['title']="NC Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";
         
         $nav_tools['location_master']=$this->utilities->selectionBox(
            array('select_name'=>'loctn',
                'select_id'=>'loctn',
                'select_width'=>120,
                'select_size'=>3,
                'required'=>false,
                'select_multiple'=>false,
                'tables'=>array(0=>'location_master'),
                'table_fields'=>array(array('location_master','loccode'),
                    array('location_master','locname')),
                'default_condition'=>'delete1=0',
                'condition'=>'',
                'order_by'=>array(array('location_master','locname','ASC')),
                'search'=>false,
                'selected_value'=>'',
                'search_fields'=>array(array('location_master','loccode'),
                    array('location_master','locname')),
                'select_options_status'=>true

                ));
         // $nav_tools['dept_master']=$this->utilities->selectionBox(
         //        array('select_name'=>'deptcode',
         //            'select_id'=>'deptcode',
         //            'select_width'=>150,
         //            'select_size'=>3,
         //            'required'=>false,
         //            'select_multiple'=>false,
         //            'tables'=>array(0=>'dept_master'),
         //            'table_fields'=>array(array('dept_master','deptcode'),
         //                array('dept_master','deptname')),
         //            'default_condition'=>'dept_master.loc="MSFA"',
         //            'condition'=>'',
         //            'order_by'=>array(array('dept_master','deptname','ASC')),
         //            'search'=>false,
         //            'search_fields'=>array(array('dept_master','deptcode'),
         //                array('dept_master','deptname')),
         //    'select_options_status'=>true

         //            ));

           $nav_tools['user_master']=$this->utilities->selectionBox(
                array('select_name'=>'resp',
                    'select_id'=>'resp',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.loc="MSFA" and user_master.ass_role<>"TM" and user_master.ass_role<>"TL"',
                    //'default_condition'=>'user_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master',''))
                    ,'debug'=>false));




//
//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if(count($employeedetails)>0||$employeedetails!=""){
//        foreach($employeedetails as $employeedetails);
//
//    }

        //if(@$employeedetails->rolename!=""){
            if($this->session->userdata("user_id")=='900522' || $this->session->userdata("user_id")=='900038' ||$this->session->userdata("user_id")=='903916' || $this->session->userdata("user_id")=='903808'  || $this->session->userdata("user_id")=='902970' || $this->session->userdata("user_id")=='907405'){
            $this->load->view('nc_module_ntry',$nav_tools);

            $this->load->view('footer');
        }else{

            $this->load->view('error');
      //  $this->load->view('error');
            $this->load->view('footer');
  }
    }

    function nc_rework_ntry(){

       //print_r($_POST);
        //exit;
          $rework_no=$this->input->get_post('reworkreportno');
        $nav_tools['rework_no']=$rework_no;

      $nav_tools['project']=$this->utilities->getConditionData(array('table'=>'rework_details',
                'field'=>'project','required_field'=>'project'
         ,'condition'=>' and `reworkreportno`="'.$rework_no.'" '));
      $nav_tools['problem_desc']=$this->utilities->getConditionData(array('table'=>'rework_details',
                'field'=>'problemdesc','required_field'=>'problemdesc'
         ,'condition'=>' and `reworkreportno`="'.$rework_no.'" '));

      $dept=$this->utilities->getConditionData(array('table'=>'rework_details',
                'field'=>'fromdept','required_field'=>'fromdept'
         ,'condition'=>' and `reworkreportno`="'.$rework_no.'" '));

         $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

        $titleData['title']="NC Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";


         $nav_tools['dept_master']=$this->utilities->selectionBox(
                array('select_name'=>'deptcode',
                    'select_id'=>'deptcode',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'dept_master'),
                    'table_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
                    'default_condition'=>'dept_master.loc="MSFA"',
                    'condition'=>'',
                    'order_by'=>array(array('dept_master','deptname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
        'select_options_status'=>true,
                    'selected_value'=>$dept
                    ));
             $nav_tools['user_master']=$this->utilities->selectionBox(
                array('select_name'=>'resp',
                    'select_id'=>'resp',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.loc="MSFA" and user_master.ass_role<>"TM" and user_master.ass_role<>"TL"',
                    //'default_condition'=>'user_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master',''))
                    ,'debug'=>false));


//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if(count($employeedetails)>0||$employeedetails!=""){
//        foreach($employeedetails as $employeedetails);
//
//    }
//
//        if(@$employeedetails->rolename!="" ){
            $this->load->view('nc_rework_ntry',$nav_tools);

            $this->load->view('footer');
//        }else{
//
//            $this->load->view('error');
//      //  $this->load->view('error');
//            $this->load->view('footer');
//  }
    }



function nc_module_ntry(){

//print_r($_POST);
//exit;
    if($this->session->userdata("user_id")!=''){
    @$total=count($_POST['resp']);
    //$responcebility=$_POST['resp1'].",".$_POST['resp2'].",".$_POST['resp3'].",".$_POST['resp4'].",".$_POST['resp5'];
   $resp2=array();
    if($_POST['hidden_value']!=0){
    foreach($_POST['resp'] as $resp){
        if($resp!=''){
       $resp2[]=$resp;
        }
    }
    $respp=array_unique($resp2);
   $responcebility=implode(',',$respp);
  }else{

       $responcebility='';
    }


       $empcode=$this->session->userdata("user_id");

       $empcode="900038";
       if($this->input->post('field')=="on"){
          $dept=1;
       }
       $loctn='';
        if($this->input->post('inhouse')=="on" || $this->input->post('deptcode')!=''){
          $dept=$this->input->post('deptcode');
          $loctn=$this->input->post('loctn');
        }



       $deptcode=$this->employeedetails->getDeptCode($empcode);
       $ncmodule_ntry_max=$this->utilities->getColMax(array('table_name'=>'ncmodule_ntry', 'column_name'=>'uniq_slno','default_condition'=>'delete1=0', 'condition'=>'','debug'=>false));


       $insert_ncmodule_ntry=array('uniq_slno'=>$ncmodule_ntry_max,'empcode'=>$empcode,'deptcode'=>$deptcode,'requesteddate'=>date("Y-m-d"),'date_of_nc'=>$this->input->post('dt_nc_open'),'nc_details'=>$this->input->post('nc_details'),'loctn'=>$loctn,'area_of_nc'=>$dept,'responcesibility'=>$responcebility,
            'target_date'=>$this->input->post('target_date'),'tracebility_no'=>$this->input->post('tracebility_no'),'rework_no'=>intval($this->input->post('rework_no')),'project'=>$this->input->post('project'));
       $ntry_data=$this->utilities->insert(array('table'=>'ncmodule_ntry','ntry_data'=>$insert_ncmodule_ntry));
        $rework_ntry_sugg=$this->input->post('rework_ntry_sugg');


        if($rework_ntry_sugg!="yes"){
           // echo "your ackno is".$ncmodule_ntry_max;
            $this->requestmail($insert_ncmodule_ntry);
            redirect('ncmodule/index/?ack='.$ncmodule_ntry_max);

        }else{
            //echo "ackno"." ".$ncmodule_ntry_max;
            $this->requestmail($insert_ncmodule_ntry);
            redirect('ncmodule/nc_rework_ntry/');

        }
    }else{
        redirect('ncmodule/index/');
    }
}

function nc_request_list(){
    
    
    
  $reopen=$this->uri->segment(3);
   $prev_nc=base64_decode(urldecode($this->uri->segment(4)));
    //exit;
    
    if($reopen=="reopen"){
        
         $prev_qry=$this->db->query("select * from nc_generation where prev_nc='".$prev_nc."' ");
                $prev_cnt=$prev_qry->num_rows();
               if($prev_cnt=="" || $prev_cnt=="0"){
     $list=$this->ncmodule_model->get_selected_generation_list($prev_nc);
     foreach($list as $result_prev);
     $ncmodule_ntry_max=$this->utilities->getColMax(array('table_name'=>'ncmodule_ntry', 'column_name'=>'uniq_slno','default_condition'=>'delete1=0', 'condition'=>'','debug'=>false));
     $insert_ncmodule_ntry=array('uniq_slno'=>$ncmodule_ntry_max,'empcode'=>$result_prev->empcode,'deptcode'=>$result_prev->deptcode,'requesteddate'=>date("Y-m-d"),'date_of_nc'=>"0000-00-00",'nc_details'=>$result_prev->nc_details,'area_of_nc'=>$result_prev->nc_observed_at,'responcesibility'=>"",
            'target_date'=>"0000-00-00",'rework_no'=>0,'project'=>$result_prev->project,'prev_nc'=>$prev_nc);
     
     
     //print_r($insert_ncmodule_ntry);
       $ntry_data=$this->utilities->insert(array('table'=>'ncmodule_ntry','ntry_data'=>$insert_ncmodule_ntry));
       }
    }
    
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        //$data['employeedetails'][0]->empname;
        $data['title']="NC List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);


         $titleData['session_activate']=$this->utilities->getSession();
        $titleData['session_activate_sts']=1;
        $this->load->view('title',$titleData);

        $nav_tools['navigation_tabs']="";
       $list=$this->ncmodule_model->getlist();
       //print_r($list);


          $list_display='';

        $j=1;
        if($list!="")
        {
            foreach ($list as $ncrequest_list)
            {

                $responcebility=explode(",",$ncrequest_list->responcesibility);

                if($ncrequest_list->prev_nc!=''){
                    $repoen="Reopen";
                }else{
                    $repoen="";
                }
                
                
                $list_display.=" <tr>
                    <td>".$j++.".<br><a href='".base_url()."index.php/ncmodule/nc_list_edit/".urlencode(base64_encode($ncrequest_list->uniq_slno))."'>Edit</a></td>
                    <td>".$this->employeedetails->getName($ncrequest_list->empcode)."</td>
                    <!--<td>".$this->employeedetails->getDeptName($ncrequest_list->deptcode)."</td>-->
                    <td>".$this->utilities->getDateFormat($ncrequest_list->requesteddate,"-","-")."</td>
                    <td>".$ncrequest_list->nc_details."</td>
                    <td>".$this->employeedetails->getDeptName($ncrequest_list->area_of_nc)."</td>
                    <td>".$this->utilities->getDateFormat($ncrequest_list->date_of_nc,"-","-")."</td>";



                  //$list_display.="   <td>".$this->employeedetails->getName($ncrequest_list->responcesibility)."</td>";

                  $list_display.="<td><table border='0'>";
                for($i=0;$i<count($responcebility);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($responcebility[$i])."<br>
                        </tr>";

                }
                $list_display.="</table></td>";

                    $list_display.="<td>".$this->utilities->getDateFormat($ncrequest_list->target_date,"-","-")."</td>
                    <td>".$ncrequest_list->rework_no."</td>
                    <td>".$ncrequest_list->project."</td>
                    <td>".$repoen."</td>
                    </tr>";
            }
        }
       $nav_tools['list_display']=$list_display;
//        $employeedetails=$this->session->userdata('employeedetails');
//         if($this->session->userdata("user_id")!=''){
//      if(count($employeedetails)>0||$employeedetails!=""){
//                        foreach($employeedetails as $employeedetails);
//           }
//                    }
//                       else{
//                         $employeedetails='';
//                       }


 $auth=$this->utilities->authrization('NC',$this->session->userdata("user_id"));
        if($auth>0){
            $this->load->view('ncrequestlist',$nav_tools);
            $this->load->view('footer');
        }else{
            $this->load->view('error');
            $this->load->view('footer');
        }
}

function nc_list_edit(){
   // echo "this is edit page";
    $rework_no=$this->input->get_post('reworkreportno');
        $nav_tools['rework_no']=$rework_no;

      $nav_tools['project']=$this->utilities->getConditionData(array('table'=>'rework_details',
                'field'=>'project','required_field'=>'project'
         ,'condition'=>' and `reworkreportno`="'.$rework_no.'" '));
      $nav_tools['problem_desc']=$this->utilities->getConditionData(array('table'=>'rework_details',
                'field'=>'problemdesc','required_field'=>'problemdesc'
         ,'condition'=>' and `reworkreportno`="'.$rework_no.'" '));

         $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

        $titleData['title']="NC Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";
            $uniq_slno=base64_decode(urldecode($this->uri->segment(3)));
            $list=$this->ncmodule_model->get_selected_list($uniq_slno);
            foreach($list as $list_total);
          $nav_tools['list']=$list_total;
    if($list_total->prev_nc!='' ){ 
//          $prevlist=$this->ncmodule_model->get_selected_list($list_total->prev_nc);
//            foreach($prevlist as $prev_data);
//         $nav_tools['prev_data']=$prev_data;
         $prevncGenlist=$this->ncmodule_model->get_selected_generation_list($list_total->prev_nc);
            foreach($prevncGenlist as $prev_gen_data);
         $nav_tools['prev_gen_data']=$prev_gen_data;
         $nav_tools['domainname']=$this->get_domain_name($prev_gen_data->domain_id);
         $nav_tools['catname']=$this->get_category_name($prev_gen_data->category_id);
         }

          if($list_total->area_of_nc!='1'){
         $nav_tools['area_nc']=$this->utilities->selectionBox(
                array('select_name'=>'nc_observed_at',
                    'select_id'=>'nc_observed_at',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'dept_master'),
                    'table_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
                    'default_condition'=>'dept_master.loc="MSFA"',
                    'condition'=>'',
                    'order_by'=>array(array('dept_master','deptname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
            'select_options_status'=>true,
                    'selected_value'=>$list_total->area_of_nc,
                    ));
             $nav_tools['location_master']=$this->utilities->selectionBox(
                array('select_name'=>'loctn',
                    'select_id'=>'loctn',
                    'select_width'=>120,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'location_master'),
                    'table_fields'=>array(array('location_master','loccode'),
                        array('location_master','locname')),
                    'default_condition'=>'delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('location_master','locname','ASC')),
                    'search'=>false,
                    'selected_value'=>$list_total->loctn,
                    'search_fields'=>array(array('location_master','loccode'),
                        array('location_master','locname')),
                    'select_options_status'=>true

                    ));
          }else{
            //$nav_tools['area_nc']=$this->employeedetails->getDeptName($list_total->area_of_nc);
             $nav_tools['area_nc']='<input type="hidden" name="nc_observed_at" id="nc_observed_at" value="'.$list_total->area_of_nc.'">'.$this->employeedetails->getDeptName($list_total->area_of_nc);
             $nav_tools['location_master']='';
          }

             $nav_tools['Resp']=$this->utilities->selectionBox(
                array('select_name'=>'resp',
                    'select_id'=>'resp',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.loc="MSFA" and user_master.ass_role<>"TM" and user_master.ass_role<>"TL"',
                    //'default_condition'=>'user_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master','')),
                    'selected_value'=>$list_total->responcesibility,
                    'debug'=>false));


              $nav_tools['category']=$this->utilities->selectionBox(
                array('select_name'=>'category_id',
                    'select_id'=>'category_id',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_category_master'),
                    'table_fields'=>array(array('nc_category_master','category_id'),
                        array('nc_category_master','category_name')),
                    'default_condition'=>'nc_category_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('nc_category_master','category_name','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_category_master','category_id'),
                        array('nc_category_master','category_name')),
              'select_options_status'=>true
                    ));
              $nav_tools['domain']=$this->utilities->selectionBox(
                array('select_name'=>'domain_id',
                    'select_id'=>'domain_id',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_domain_master'),
                    'table_fields'=>array(array('nc_domain_master','domain_id'),
                        array('nc_domain_master','Fullname')),
                    'default_condition'=>'nc_domain_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('nc_domain_master','Fullname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_domain_master','domain_id'),
                        array('nc_domain_master','Fullname')),
              'select_options_status'=>true
                    ));


              $nav_tools['assign']=$this->utilities->selectionBox(
                array('select_name'=>'assign',
                    'select_id'=>'assign',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.crnt_sts="1" ',
                    //'default_condition'=>'user_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master','')),

                    'debug'=>false));


//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if(count($employeedetails)>0||$employeedetails!=""){
//        foreach($employeedetails as $employeedetails);
//
//    }
//
//        if(@$employeedetails->rolename!="" ){
            $this->load->view('nc_edit',$nav_tools);

            $this->load->view('footer');
//        }else{
//
//            $this->load->view('error');
//      //  $this->load->view('error');
//            $this->load->view('footer');
//  }
}

function get_responbility(){
    $tr_id=$this->input->post('tr_id');
       $incc=$tr_id+1;

      $nav_tools['user_master']=$this->utilities->selectionBox(
                array('select_name'=>'resp[]',
                    'select_id'=>'resp'.$incc.'',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'(user_master.loc="MSFA" ) or (user_master.loc="MSDC") ',
                    //'default_condition'=>'user_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master',''))
                    ,'debug'=>false));



$mainpage="<tr><td>".$nav_tools['user_master']."</td></tr>";
//$mainpage='<tr id="resp_tr'.$incc.'"><td>'.$nav_tools['user_master'].'<span id="respremove'+k+'" onclick="removetr('+k+')" style=" font-size: 12px; color: red; float:right; cursor:pointer;"><img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span></td></tr>';
      echo json_encode($mainpage);
}


function get_mailresponbility(){
    $tr_id=$this->input->post('tr_id');
       $incc=$tr_id+1;

      $nav_tools['user_master']=$this->utilities->selectionBox(
                array('select_name'=>'resp[]',
                    'select_id'=>'resp'.$incc.'',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    //'default_condition'=>'(user_master.loc="MSFA" ) or (user_master.loc="MSDC") ',
                    'default_condition'=>'user_master.delete1=0 and user_master.crnt_sts=1',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master',''))
                    ,'debug'=>false));



//$mainpage="<tr><td>".$nav_tools['user_master']."</td></tr>";
$mainpage='<tr id="resp_tr'.$incc.'"><td>'.$nav_tools['user_master'].'<span id="respremove'.$incc.'" onclick="removetr('.$incc.')" style=" font-size: 12px; color: red; float:right; cursor:pointer;"><img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span></td></tr>';
      echo json_encode($mainpage);
}
function get_mailresponbility1(){
    $tr_id1=$this->input->post('tr_id1');
       $incc=$tr_id1+1;

      $nav_tools['user_master']=$this->utilities->selectionBox(
                array('select_name'=>'resp[]',
                    'select_id'=>'resp'.$incc.'',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    //'default_condition'=>'(user_master.loc="MSFA" ) or (user_master.loc="MSDC") ',
                    'default_condition'=>'user_master.delete1=0 and user_master.crnt_sts=1',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master',''))
                    ,'debug'=>false));



//$mainpage="<tr><td>".$nav_tools['user_master']."</td></tr>";
$mainpage='<tr id="resp_tr'.$incc.'" style="position:relative;left:200px;"><td>'.$nav_tools['user_master'].'</td></tr>';
// $mainpage='<tr id="resp_tr'.$incc.'" style="position:relative;bottom:300px;left:500px;"><td>'.$nav_tools['user_master'].'<span id="respremove'.$incc.'" onclick="removetr('.$incc.')" style=" font-size: 12px; color: red; float:right; cursor:pointer;"><img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span></td></tr>';
      echo json_encode($mainpage);
}


function get_assign(){
    $tr_id=$this->input->post('tr_id');
       $incc=$tr_id+1;


            $nav_tools['assign']=$this->utilities->selectionBox(
                array('select_name'=>'assign[]',
                    'select_id'=>'assign'.$incc.'',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.loc="MSFA" and user_master.department="1111" ',
                    //'default_condition'=>'user_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master','')),

                    'debug'=>false));


$mainpage="<tr><td>".$nav_tools['assign']."</td></tr>";
      echo json_encode($mainpage);
}


function nc_generation_ntry(){


//print_r($_POST);
//exit;
    if($this->session->userdata("user_id")!=''){
$assign2=array();

if($_POST['hidden_value']!='0'){
     foreach($_POST['assign'] as $assign){
        if($assign!=''){
       $assign2[]=$assign;
          $nc_assign_max=$this->utilities->getColMax(array('table_name'=>'nc_generation', 'column_name'=>'uniq_slno','default_condition'=>'delete1=0', 'condition'=>'','debug'=>false));
            $insert_assign_ntry=array('slno'=>$nc_assign_max,'nc_tag_slno'=>$this->input->post('uniq_slno'),'resp_code'=>$assign,'type'=>'assign');
//$ntry_data=$this->utilities->insert(array('table'=>'nc_responcebility','ntry_data'=>$insert_assign_ntry));
        }
    }
}
   $assp=array_unique($assign2);
   //print_r(array_unique($resp2));
   $asign=implode(',',$assp);


     $responcebility=explode(",",$_POST['responcesibility']);
 for($i=0;$i<count($responcebility);$i++)
                {

                 //print_r($responcebility[$i]);
            $nc_resp_max=$this->utilities->getColMax(array('table_name'=>'nc_generation', 'column_name'=>'uniq_slno','default_condition'=>'delete1=0', 'condition'=>'','debug'=>false));
            $insert_resp_ntry=array('slno'=>$nc_resp_max,'nc_tag_slno'=>$this->input->post('uniq_slno'),'resp_code'=>$responcebility[$i],'type'=>'resp');
          // $ntry_data=$this->utilities->insert(array('table'=>'nc_responcebility','ntry_data'=>$insert_resp_ntry));
                }




        $domain_name=$this->utilities->getConditionData(array('table'=>'nc_domain_master',
                'field'=>'domain_name','required_field'=>'domain_name'
         ,'condition'=>' and `domain_id`="'.$this->input->post('domain_id').'" '));

       $empcode=$this->session->userdata("user_id");
       $deptcode=$this->employeedetails->getDeptCode($empcode);
       // $ncgeneration_ntry_max=$this->utilities->getColMax(array('table_name'=>'nc_generation', 'column_name'=>'uniq_slno','default_condition'=>'delete1=0', 'condition'=>'','debug'=>false));

       $ncgeneration_ntry_max=$this->input->post('uniq_slno');
       
       $project=substr($this->input->post('project'),0,3);
       $domain=substr($domain_name,0,1);
       $ncgeneration_no=$ncgeneration_ntry_max.$project.$domain;

        if($this->input->post('prev_nc')!=""){
           
             $nc_tag_slno=$this->utilities->getConditionData(array('table'=>'nc_generation',
                'field'=>'nc_tag_slno','required_field'=>'nc_tag_slno'
         ,'condition'=>' and `uniq_slno`="'.$this->input->post('prev_nc').'" '));
           $ncgeneration_no=$ncgeneration_ntry_max."(".$nc_tag_slno.")";
       }
       
       $insert_ncgeneration_ntry=array('uniq_slno'=>$ncgeneration_ntry_max,'nc_tag_slno'=>$ncgeneration_no,'sub_uniq_slno'=>$this->input->post('uniq_slno'),'empcode'=>$empcode,'deptcode'=>$deptcode,'requesteddate'=>date("Y-m-d"),'date_of_nc'=>$this->input->post('dt_nc_open'),'nc_details'=>$this->input->post('nc_details'),'loctn'=>$this->input->post('loctn'),'nc_observed_at'=>$this->input->post('nc_observed_at'),'responcesibility'=>$this->input->post('responcesibility'),
            'target_date'=>$this->input->post('target_date'),'prob_desc'=>$this->input->post('prob_desc'),'project'=>$this->input->post('project'),'nc_title'=>$this->input->post('nc_title'),'domain_id'=>$this->input->post('domain_id'),'category_id'=>$this->input->post('category_id'),'assign'=>$asign,'prev_nc'=>$this->input->post('prev_nc'),'reopen_reson'=>$this->input->post('reopen_reson'),'tracebility_no'=>$this->input->post('tracebility_no'));

       $ntry_data=$this->utilities->insert(array('table'=>'nc_generation','ntry_data'=>$insert_ncgeneration_ntry));


         $update_nc=array('nc_generation_status'=>'1');
         $uniq_slno=array('uniq_slno'=>$this->input->post('uniq_slno'));
         $ntry_data=$this->utilities->update(array('table'=>'ncmodule_ntry','update_data'=>$update_nc,'update_condition'=>$uniq_slno));




        if($ntry_data){
           // echo "your ackno is".$ncmodule_ntry_max;
             if($this->input->post('prev_nc')!=""){
                 $this->ncgenerationRepoenmail($insert_ncgeneration_ntry);
             }else{
            $this->ncgenerationmail($insert_ncgeneration_ntry);
             }
            
            redirect('ncmodule/nc_request_list/?ack='.$ncgeneration_ntry_max);
        }
    }
    else{
        redirect('ncmodule/nc_request_list');
    }
}
function nc_generation_list(){
    
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        //$data['employeedetails'][0]->empname;
        $data['title']="NC Generation List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

         $titleData['session_activate']=$this->utilities->getSession();
        $titleData['session_activate_sts']=1;
        $this->load->view('title',$titleData);


        $nav_tools['navigation_tabs']="";
       $list=$this->ncmodule_model->get_nc_generation_list();
       $nav_tools['nccount']=count($list);

       //print_r($list);


          $list_display='';

        $k=1;
        if($list!="")
        {
            foreach ($list as $ngeneration_list)
            {

                $responcebility=explode(",",$ngeneration_list->responcesibility);
                $assign=explode(",",$ngeneration_list->assign);
                $cat=explode(",",$ngeneration_list->category_id);
                //print_r($responcebility);


                $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                    $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

               // $datediff=$date2-$date1;
               // $noofdays=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays=$kpidates;

                if(in_array($this->session->userdata("user_id"),$assign)||in_array($this->session->userdata("user_id"),$responcebility)  ||
                        $this->session->userdata("user_id")=='903808' || $this->session->userdata("user_id")=='902970' || $this->session->userdata("user_id")=='902970' || $this->session->userdata("user_id")=='900522'){


                $edit=" <a href='".base_url()."index.php/ncmodule/nc_generation_edit/".urlencode(base64_encode($ngeneration_list->uniq_slno))."'>8D Edit</a>";
                $update="<a href='javascript:;' onclick='getthirdparty(".$ngeneration_list->uniq_slno.")'>Update</a>";

                $list_display.=" <tr><td>".$k."</td>
                    <td>".$ngeneration_list->nc_tag_slno."<br><br>$update
                       <br>$edit</td>
                   <!-- <td>".$this->employeedetails->getName($ngeneration_list->empcode)."</td>
                    <td>".$this->employeedetails->getDeptName($ngeneration_list->deptcode)."</td>
                    <td>".$this->utilities->getDateFormat($ngeneration_list->requesteddate,"-","-")."</td>-->
                    <td>".$this->utilities->getDateFormat($ngeneration_list->date_of_nc,"-","-")."</td>
                    <td>".$ngeneration_list->nc_title."</td>
                    <td>".$this->employeedetails->getDeptName($ngeneration_list->nc_observed_at )."</td>";

                  //$list_display.="   <td>".$this->employeedetails->getName($ncrequest_list->responcesibility)."</td>";

                  $list_display.="<td><table border='0'>";
                for($i=0;$i<count($responcebility);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($responcebility[$i])."
                        </tr>";

                }
                $list_display.="</table></td>";

                    $list_display.="<td>".$this->utilities->getDateFormat($ngeneration_list->target_date,"-","-")."</td>
                    <td>".$ngeneration_list->project."</td>
                    <td>".$this->get_domain_name($ngeneration_list->domain_id)."</td>
                    <td>".$this->get_status($ngeneration_list->status)."</td>
                     <td>".$noofdays."</td>
                     ";



//                       $list_display.="<td><table border='0'>";
//                for($i=0;$i<count($cat);$i++)
//                {
//                    $list_display.="<tr>".$this->get_category_name($cat[$i])."
//                        </tr>";
//
//                }
//                $list_display.="</table></td>";

       $list_display.="<td><table border='0'>";
                for($i=0;$i<count($assign);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($assign[$i])."
                        </tr>";
                }
                $list_display.="</table></td></tr>";
                   //$list_display.=" <td><a href='".base_url()."index.php/ncmodule/nc_generation_edit/$ngeneration_list->uniq_slno'>Edit</a></td></tr>";


                }else{
                 $list_display.='';
                 $nav_tools['nccount']=0;
                }
$k++;
            }
        }
       $nav_tools['list_display']=$list_display;
//        $employeedetails=$this->session->userdata('employeedetails');
//
//          if($this->session->userdata("user_id")!=''){
//      if(count($employeedetails)>0||$employeedetails!=""){
//                        foreach($employeedetails as $employeedetails);
//           }
//                    }
//                       else{
//                         $employeedetails='';
//
//                       }

// $auth=$this->utilities->authrization('NC',$this->session->userdata("user_id"));
//        if($this->employeedetails->getDeptCode($this->session->userdata("user_id"))==1111 || $this->session->userdata("user_id")=='900427' || $this->session->userdata("user_id")=='900499'
//           || $this->session->userdata("user_id")=='900346'|| $this->session->userdata("user_id")=='901467'|| $this->session->userdata("user_id")=='900461'||$this->session->userdata("user_id")=='900094'
//           ||$this->session->userdata("user_id")=='900063'||$this->session->userdata("user_id")=='901760'||$this->session->userdata("user_id")=='900023'||$this->session->userdata("user_id")=='900084'
//           ||$this->session->userdata("user_id")=='900034'||$this->session->userdata("user_id")=='900529'||$this->session->userdata("user_id")=='900080'||$this->session->userdata("user_id")=='903808'){
//            $this->load->view('ncgenerationlist',$nav_tools);

//     if(@$employeedetails!="" ){
             $this->load->view('ncgenerationlist',$nav_tools);
            $this->load->view('footer');
//        }else{
//            $this->load->view('error');
//            $this->load->view('footer');
//        }
}
function nc_generation_edit(){


    $rework_no=$this->input->get_post('reworkreportno');
    $nav_tools['rework_no']=$rework_no;

      $nav_tools['project']=$this->utilities->getConditionData(array('table'=>'rework_details',
                'field'=>'project','required_field'=>'project'
         ,'condition'=>' and `reworkreportno`="'.$rework_no.'" '));
      $nav_tools['problem_desc']=$this->utilities->getConditionData(array('table'=>'rework_details',
                'field'=>'problemdesc','required_field'=>'problemdesc'
         ,'condition'=>' and `reworkreportno`="'.$rework_no.'" '));

         $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);



$nav_tools['status_details']=$this->utilities->selectionBox(
                array('select_name'=>'status',
                    'select_id'=>'status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_status_master'),
                    'table_fields'=>array(array('nc_status_master','status'),
                        array('nc_status_master','status_name')),
                    'default_condition'=>'nc_status_master.delete1=0 and nc_status_master.status=9',
                    'condition'=>'',
                    'order_by'=>array(array('nc_status_master','status_name','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_status_master','status_name')),
          'selected_value'=>'',
          'disabled'=>'false',

                     'select_options'=>array(array('nc_status_master',''))
                    ,'debug'=>false,
                    'selected_value'=>'',
          'disabled'=>'flase'

                    ));
$values=$this->ncmodule_model->getprojects();
        $dispdata='';
        $dispdata.='<option value="">--</option>';
      foreach($values as $data){
  $dispdata.='<option value="'.$data->project_no.'">'.$data->project.'</option>';

        }

            $nav_tools['proj']=$dispdata;

          // $this->load->view('title',$titleData);
            $nav_tools['navigation_tabs']="";
            $uniq_slno=base64_decode(urldecode($this->uri->segment(3)));
            $view_only=$this->uri->segment(4);

         $nav_tools['problem']=$this->getFilename(array('uniq_slno'=>$uniq_slno,'type'=>'problem_attachment'));

         $nav_tools['closed']=$this->getMultipleFilename(array('uniq_slno'=>$uniq_slno,'type'=>'closed'));

         $nav_tools['cost_non']=$this->getMultipleFilename(array('uniq_slno'=>$uniq_slno,'type'=>'cost_att'));

         $nav_tools['update']=$this->getUpdateMultipleFilename(array('uniq_slno'=>$uniq_slno));
        
       

            $list=$this->ncmodule_model->get_selected_generation_list($uniq_slno);
          
            foreach($list as $list_total);
          $nav_tools['list']=$list_total;


           $nav_tools['end_user']=  $this->utilities->selectionBox(
                array('select_name'=>'end_user',
                    'select_id'=>'end_user',
                    'select_width'=>125,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.empcode<>0',
                    'condition'=>' and active_name="A" and `crnt_sts`="1"',
                    /*'condition'=>'',*/
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),array('user_master','empname')),
                    'selected_value'=>$list_total->end_user,
                    'debug'=>false));



$hist5Disp='';
$why_edit='';
$i=1;
             $historyWhyData=$this->ncmodule_model->getHistoryWhy($list_total->uniq_slno);
              $nav_tools['CounthistoryWhyData']=count($historyWhyData);
     foreach($historyWhyData as $hist5Data){
  $hist5Disp.='<tr><td>'.$hist5Data->why.'</td><!--<td>'.$hist5Data->created_by.'</td><td>'.$hist5Data->timestamp.'</td>-->
  </tr>';

        $why_edit.='<tr id="whyrow'.$i.'" class="whyrow">
            <td>Why:<textarea name="why[]" id="why'.$i.'">'.$hist5Data->why.' </textarea>
            <span id="removeWhy'.$i.'" onclick="removeWhy('.$i.')" style=" font-size: 12px; color: red;  cursor:pointer;">
            <img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span>
                </td></tr>';
$i++;
  }
$nav_tools['hist5Disp']=$hist5Disp;
$nav_tools['why_edit_data']=$why_edit;


$histCAPDisp='';
$histCAPDisp2='';
$i=1;
             $historyCAPData=$this->ncmodule_model->get_CAP($list_total->uniq_slno);
             $nav_tools['counthistCAPDisp']=count($historyCAPData);
     foreach($historyCAPData as $histCAPData){
  $histCAPDisp.='<tr><td>'.$histCAPData->corr_action.'</td><td>'.$histCAPData->date_initiation.'</td><td>'.$histCAPData->CAresponce.'</td><td>'.$histCAPData->CA_Target.'</td><td>'.$histCAPData->CAstatus.'</td>
  </tr>';

        $histCAPDisp2.='<tr id="rowCAP'.$i.'" class="rowCAP" onload="datepicker()"><td><textarea id="corr_action'.$i.'" name="corr_action[]">'.$histCAPData->corr_action.'</textarea></td>
            <td><input type="text" style="width:125px;" id="date_initiation'.$i.'" name="date_initiation[]" value="'.$histCAPData->date_initiation.'"></td>
            <td><input type="text" id="CAresponce'.$i.'" name="CAresponce[]" value="'.$histCAPData->CAresponce.'"></td>
            <td><input type="text" style="width:125px;" id="CAP_Target'.$i.'" name="CA_Target[]" value="'.$histCAPData->CA_Target.'"></td>
            <td><input type="text" id="CAstatus'.$i.'" name="CAstatus[]" value="'.$histCAPData->CAstatus.'"></td>
            <td><input type="hidden" id="CAType'.$i.'" name="CAType[]" value="CAP">
            <span id="removeCAP'.$i.'" onclick="CAE('.$i.')" style=" font-size: 12px; color: red; float:right; cursor:pointer;">
            <img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span></td>
  </tr>';

      //  $upender.='<tr><td><textarea id="corr_action" name="corr_action[]">'.$histCAPData->corr_action.'<textarea></td></tr>';

        //$histCAPDisp2.='<tr><td><textarea id="corr_action'.$i.'" name="corr_action[]">'.$histCAPData->corr_action.'<textarea></td></tr>';
    $i++;
  }

$nav_tools['histCAPDisp']=$histCAPDisp;
$nav_tools['histCAPDispnew']=$histCAPDisp2;




$histCAEDisp='';
$histCAEDisp2='';
$histCAPDisp2='';
$i=1;
             $historyCAEData=$this->ncmodule_model->get_CAE($list_total->uniq_slno);
             $nav_tools['counthistCAEDisp']=count($historyCAEData);
     foreach($historyCAEData as $histCAEData){
  $histCAEDisp.='<tr><td>'.$histCAEData->corr_action.'</td><td>'.$histCAEData->date_initiation.'</td><td>'.$histCAEData->CAresponce.'</td><td>'.$histCAEData->CA_Target.'</td><td>'.$histCAEData->CAstatus.'</td>
  </tr>';


          $histCAEDisp2.='<tr id="rowCAE'.$i.'" class="rowCAE" onload="datepickerCAE()"><td><textarea id="corr_action'.$i.'" name="corr_action[]">'.$histCAEData->corr_action.'</textarea></td>
            <td><input type="text" style="width:125px;" id="CAE_date_initiation'.$i.'" name="date_initiation[]" value="'.$histCAEData->date_initiation.'"></td>
            <td><input type="text" id="CAresponce'.$i.'" name="CAresponce[]" value="'.$histCAEData->CAresponce.'"></td>
            <td><input type="text" style="width:125px;" id="CAE_Target'.$i.'" name="CA_Target[]" value="'.$histCAEData->CA_Target.'"></td>
            <td><input type="text" id="CAstatus'.$i.'" name="CAstatus[]" value="'.$histCAEData->CAstatus.'"></td>
            <td><input type="hidden" id="CAType'.$i.'" name="CAType[]" value="CAE">
            <span id="removeCAP'.$i.'" onclick="CAE('.$i.')" style=" font-size: 12px; color: red; float:right; cursor:pointer;">
            <img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span></td>
  </tr>';
          $i++;
  }
$nav_tools['histCAEDisp']=$histCAEDisp;
$nav_tools['histCAEDispnew']=$histCAEDisp2;

$verification='';
$verify_edit='';
$i=1;
             $historyVEData=$this->ncmodule_model->get_CAV($list_total->uniq_slno);
             $nav_tools['CounthistoryVEData']=count($historyVEData);
     foreach($historyVEData as $histVEData){
  $verification.='<tr><td>'.$histVEData->ve_action.'</td><td>'.$histVEData->ve_respon.'</td><td>'.$histVEData->ve_status.'</td>
  </tr>';

        $verify_edit.='<tr id="rowveri'.$i.'" class="rowveri"><td><textarea name="ve_action[]" id="veaction'.$i.'">'.$histVEData->ve_action.'</textarea></td>
            <td><input type="text" name="ve_respon[]" id="verespon'.$i.'"   value="'.$histVEData->ve_respon.'" style="width:120px;"></td>
            <td><input type="text" name="ve_status[]" id="vestatus'.$i.'"   value="'.$histVEData->ve_status.'" style="width:120px;"></td>
           <td><span id="removeVERI'.$i.'" onclick="VERI('.$i.')" style=" font-size: 12px; color: red; float:right; cursor:pointer;"><img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span></td></tr>';

        $i++;
        }
$nav_tools['verification']=$verification;
$nav_tools['verify_edit_data']=$verify_edit;

$PREV='';
$PREV_Edit='';
$i=1;
             $historyPREVData=$this->ncmodule_model->get_PREV($list_total->uniq_slno);
             $nav_tools['CounthistoryPREVData']=count($historyPREVData);
   foreach($historyPREVData as $histPREVData){
  $PREV.='<tr><td>'.$histPREVData->doctype.'</td><td>'.$histPREVData->docno.'</td><td>'.$histPREVData->revno.'</td><td>'.$histPREVData->prev_respon.'</td><td>'.$histPREVData->prev_status.'</td>
  </tr>';

        $PREV_Edit.='<tr id="rowprev'.$i.'" class="rowprev"><td>'.$histPREVData->doctype.'<input type="hidden" name="doctype[]" id="doctype'.$i.'"   value="'.$histPREVData->doctype.'" style="width:120px;"></td>
            <td><input type="text" name="docno[]" id="docno'.$i.'"   value="'.$histPREVData->docno.'" style="width:120px;"></td>
            <td><input type="text" name="revno[]" id="revno'.$i.'"   value="'.$histPREVData->revno.'" style="width:120px;"></td>
            <td><input type="text" name="prev_respon[]" id="prev_respon'.$i.'"   value="'.$histPREVData->prev_respon.'" style="width:120px;"></td>
            <td><input type="text" name="prev_status[]" id="prevstatus'.$i.'"   value="'.$histPREVData->prev_status.'" style="width:120px;"></td>
            <td><span id="removePREV'.$i.'" onclick="PREV('.$i.')" style=" font-size: 12px; color: red; float:right; cursor:pointer;"><img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span></td></tr>';
  $i++;
  }
$nav_tools['PREV']=$PREV;
$nav_tools['PREV_Edit_Data']=$PREV_Edit;

$LOOK='';
$LOOK_Edit='';
$proj_look='';


$i=1;
             $historyLookData=$this->ncmodule_model->get_Look($list_total->uniq_slno);
             $nav_tools['CounthistoryLookData']=count($historyLookData);
     foreach($historyLookData as $histLookData){
  $LOOK.='<tr><td>'.$this->get_project($histLookData->proj).'</td><td>'.$histLookData->la_details.'</td><td>'.$histLookData->la_respon.'</td><td>'.$histLookData->la_status.'</td>
  </tr>';

         $proj_look=$this->utilities->selectionBox(array('select_name'=>'proj[]',
                    'select_id'=>'proj'.$i.'',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project_no'),
                      array('projects','project')),
                    'default_condition'=>'projects.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$histLookData->proj));



$values='';
$values=$this->ncmodule_model->getprojects();
        $dispdatalo='';
        $dispdatalo.='<select name="proj[]" id="proj'.$i.'"  >
                                    <option value="">--</option>';
      foreach($values as $data){

                        if($histLookData->proj==$data->project_no){
                            $selected="selected";
                        }else{
                            $selected="";
                        }
  $dispdatalo.='<option value="'.$data->project_no.'" '.$selected.'>'.$data->project.'</option>';

        }
         $dispdatalo.='</select>';

    $LOOK_Edit.='<tr id="rowla'.$i.'" class="rowla"><td>'.$dispdatalo.'</td>
        <td><textarea name="la_details[]" id="ladetails'.$i.'">'.$histLookData->la_details.'</textarea></td>
        <td><input type="text" name="la_respon[]" id="larespon'.$i.'"   value="'.$histLookData->la_respon.'" style="width:120px;"></td>
        <td><input type="text" name="la_status[]" id="lastatus'.$i.'"   value="'.$histLookData->la_status.'" style="width:120px;"></td>
        <td><span id="removeLA'.$i.'" onclick="LA('.$i.')" style=" font-size: 12px; color: red; float:right; cursor:pointer;"><img src="'.base_url().'/public/images/onebit_33.png" width="15" height="15"/></span></td></tr>';

          $i++;
        }
$nav_tools['LOOK']=$LOOK;
$nav_tools['LOOK_Edit_data']=$LOOK_Edit;



             if($list_total->nc_observed_at!='1'){
         $nav_tools['area_nc']=$this->utilities->selectionBox(
                array('select_name'=>'nc_observed_at',
                    'select_id'=>'nc_observed_at',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'disabled'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'dept_master'),
                    'table_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
                    'default_condition'=>'dept_master.loc="MSFA"',
                    'condition'=>'',
                    'order_by'=>array(array('dept_master','deptname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
            'select_options_status'=>true,
                    'selected_value'=>$list_total->nc_observed_at,
                    ));
         $nav_tools['location_master']=$this->utilities->selectionBox(
            array('select_name'=>'loctn',
                'select_id'=>'loctn',
                'select_width'=>120,
                'select_size'=>3,
                'required'=>false,
                'disabled'=>true,
                'select_multiple'=>false,
                'tables'=>array(0=>'location_master'),
                'table_fields'=>array(array('location_master','loccode'),
                    array('location_master','locname')),
                'default_condition'=>'delete1=0',
                'condition'=>'',
                'order_by'=>array(array('location_master','locname','ASC')),
                'search'=>false,
                'selected_value'=>$list_total->loctn,
                'search_fields'=>array(array('location_master','loccode'),
                    array('location_master','locname')),
                'select_options_status'=>true

                ));
          }else{
            //$nav_tools['area_nc']=$this->employeedetails->getDeptName($list_total->area_of_nc);
             $nav_tools['area_nc']='<input type="hidden" name="nc_observed_at" id="nc_observed_at" value="'.$list_total->nc_observed_at.'">'.$this->employeedetails->getDeptName($list_total->nc_observed_at);
             $nav_tools['location_master']='';
          }


             $nav_tools['Resp']=$this->utilities->selectionBox(
                array('select_name'=>'resp',
                    'select_id'=>'resp',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.loc="MSFA" and user_master.ass_role<>"TM" and user_master.ass_role<>"TL"',
                    //'default_condition'=>'user_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master','')),
                    'selected_value'=>$list_total->responcesibility,
                    'debug'=>false));

             $disabled_cat="true";
             if($this->session->userdata("user_id")=="903808" || $this->session->userdata("user_id")=="902970" || $this->session->userdata("user_id")=="902970" || $this->session->userdata("user_id")=="900522"){
                 $disabled_cat="false";
             }

              $nav_tools['category']=$this->utilities->selectionBoxTest(
                array('select_name'=>'category_id[]',
                    'select_id'=>'category_id',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'disabled'=>$disabled_cat,
                    'select_multiple'=>true,
                    'tables'=>array(0=>'nc_category_master'),
                    'table_fields'=>array(array('nc_category_master','category_id'),
                        array('nc_category_master','category_name')),
                    'default_condition'=>'nc_category_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('nc_category_master','category_name','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_category_master','category_id'),
                        array('nc_category_master','category_name')),
              'select_options_status'=>true,
                    'selected_value'=>$list_total->category_id,
                    ));
              $nav_tools['domain']=$this->utilities->selectionBox(
                array('select_name'=>'domain_id',
                    'select_id'=>'domain_id',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'disabled'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_domain_master'),
                    'table_fields'=>array(array('nc_domain_master','domain_id'),
                        array('nc_domain_master','Fullname')),
                    'default_condition'=>'nc_domain_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('nc_domain_master','Fullname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_domain_master','domain_id'),
                        array('nc_domain_master','Fullname')),
              'select_options_status'=>true,
                   'selected_value'=>$list_total->domain_id,
                    ));

              $nav_tools['proj2']=$this->utilities->selectionBox(
                array('select_name'=>'project_no',
                    'select_id'=>'project_no',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project_no'),
                        array('projects','project')),
                    'default_condition'=>'projects.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('projects','project_no'),
                        array('projects','project')),
              'select_options_status'=>true,
                   'selected_value'=>'',
                    ));




$nav_tools['viewonly']=$view_only;

              $nav_tools['assign']=$this->utilities->selectionBox(
                array('select_name'=>'assign',
                    'select_id'=>'assign',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'user_master.loc="MSFA" and user_master.department="1111" ',
                    //'default_condition'=>'user_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),
                        array('user_master','empname')),
                   'select_options_status'=>false,
                    'select_options'=>array(array('user_master','')),

                    'debug'=>false));


        $subAssQry=$this->ncmodule_model->getServiceSubassemblies($list_total->uniq_slno);

        $nav_tools['subass']='';$ser=1;
        foreach($subAssQry as $subAssRow)
        {
            $nav_tools['subass'].="<tr id='currAss'".$ser."'><td><input type='text' name='fitemmcode[]' onclick='getMatCode(".$ser.",this.id)' onblur='getMaterialDesc(this.value,".$ser.")' id='fitemmcode".$ser."' style='width:100px;' value='".$subAssRow->fitemmcode."'></td><td><textarea name='fitemdesc[]' readonly id='fitemdesc".$ser."'>".$this->utilities->getShortText($subAssRow->fitemmcode)."</textarea></td><td><input type='text' name='fitemsno[]' id='fitemsno".$ser."' style='width:100px;' value='".$subAssRow->fitemsno."'></td>
                                   <td><textarea name='remarks[]'  id='remarks".$ser."'>".$subAssRow->remarks."</textarea></td><!--<td><input type='text' name='replaceditemsno[]' id='replaceditemsno".$ser."' style='width:100px;' value='".$subAssRow->replaceditemsno."'></td><td><input type='text' name='replaced_item_tested_date[]' id='replaced_item_tested_date".$ser."' style='width:100px;' value='".$subAssRow->replaced_item_tested_date."'></td>--></tr>";
            $ser++;
        }
           $nav_tools['number_of_items']=$ser-1;

        $user_result = $this->ncmodule_model->getArrayTable("user_master"," and `crnt_sts`='1' and `empname`<>'' order by `empname`");
        $assoc_usr="";
        $assoc_usr.="<option value=''>--Select--</option>";
        foreach ($user_result as $uval) {
            $assoc_usr.="<option value='".$uval->empcode."'>".$uval->empname."</option>";
        }
        $nav_tools['usermastm'] =$assoc_usr;


//        $employeedetails=$this->session->userdata('employeedetails');


//      if(count($employeedetails)>0||$employeedetails!=""){
//        foreach($employeedetails as $employeedetails);
//
//    }

//        if(@$employeedetails->rolename!="" ){
            $this->load->view('nc_generation_edit',$nav_tools);

            $this->load->view('footer');
//        }else{
//
//            $this->load->view('error');
//      //  $this->load->view('error');
//            $this->load->view('footer');
//  }
}
function update1(){

    if(count((array)@$_POST['fitemmcode'])>0){
                    $this->ncmodule_model->subassemblyadd();
    }            

                    $path=getcwd().'/application/views/attachments/ncattachments/problem_attachment/';

                    $config['upload_path'] = $path;

                    $config['allowed_types'] = '*';
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $field_name2 = "nc_prob_attach";
                    $this->upload->do_upload($field_name2);
                    $file_data2=$this->upload->data();

                                  if($file_data2['file_name']!=''){
                               $type=array('type'=>'problem_attachment','uniq_slno'=>$this->input->post('uniq_slno'));
                               $close_file_data=array_merge($file_data2,$type);

                $this->utilities->insert(array('table'=>'nc_attachments','ntry_data'=>$close_file_data));
//                 $update_prob_attach=array('nc_prob_attach'=>$file_data2['file_name']);
//                 $nc_gen_no=array('nc_tag_slno'=>$this->input->post('nc_gen_no'));
//                 $ntry_data=$this->utilities->update(array('table'=>'nc_generation','update_data'=>$update_prob_attach,'update_condition'=>$nc_gen_no));
                         }

               $path=getcwd().'/application/views/attachments/ncattachments/cost_att/';

                    $config['upload_path'] = $path;

                    $config['allowed_types'] = '*';
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $field_name3 = "cost_non";
                    $this->upload->do_upload($field_name3);
                    $file_data3=$this->upload->data();
//print_r($file_data3);
//exit;Edp_status
                                  if($file_data3['file_name']!=''){
                               $type=array('type'=>'cost_att','uniq_slno'=>$this->input->post('uniq_slno'));
                               $close_file_data=array_merge($file_data3,$type);

                           $this->utilities->insert(array('table'=>'nc_attachments','ntry_data'=>$close_file_data));
                         }





                            $cat=array();
                             for($i=1;$i<count((array)@$_POST['category_id']); $i++){
                            //        print_r($_POST['category_id'][$i]);
                            //        echo "<br>";
                                    $cat[]=@$_POST['category_id'][$i];
                                }
                               $respp=array_unique($cat);
                               $categoury=implode(',',$respp);

                               if($this->input->post('req_cl')=='Request To Close NC'){
                                     //$this->tohodmail($array);
                                   $this->toassoc_prev(@$this->input->post('assoc_prev'),$this->input->post('nc_gen_no'),$this->input->post('responcesibility'),@$this->input->post('dfmea'),@$this->input->post('pfmea'));
                                   $status="8";
                                }else{
                                   $slno=$this->input->post('uniq_slno');
                                    $status=$this->utilities->getConditionData(array('table'=>'nc_generation',
                                        'field'=>'status','required_field'=>'status'
                                        ,'condition'=>' and `uniq_slno`="'.$slno.'" '));
                                    if($this->input->post('status')!=''){
                                       $status= $this->input->post('status');
                                    }

                                }


                  if($this->input->post('dfmea')=='on'){
                                $dfmea="DFMEA";
                            }else{
                                $dfmea="";
                            }

                            if($this->input->post('pfmea')=='on'){
                                $pfmea="PFMEA";
                            }else{
                                $pfmea="";
                            }
    //exit;
                            $assoc_prev="'".@implode("','",@$this->input->post('assoc_prev'))."'";
                            if($this->input->post('future_check')=='on'){
                                $future_chck='1';
                                $date_future_trg =date('Y-m-d',strtotime($this->input->post('date_future_trg')));
                            }else{
                                $future_chck='0';
                                $date_future_trg ='0000-00-00';
                            }
                $update_update1=array('target_date'=>$this->input->post('target_date'),'date_of_nc'=>$this->input->post('dt_nc_open'),'nc_title'=>$this->input->post('nc_title'),'tracebility_no'=>$this->input->post('tracebility'),'lot_qty'=>$this->input->post('lot_qty'),'aff_qty'=>$this->input->post('aff_qty'),'def_qty'=>$this->input->post('def_qty'),'wt_prob'=>$this->input->post('wt_prob')
                    ,'wh_happend'=>$this->input->post('wh_happend'),'who'=>$this->input->post('who'),'how'=>$this->input->post('how'),'who_owner'=>$this->input->post('who_owner'),'detect_with_prasent'=>$this->input->post('detect_with_prasent')
                    ,'CAaction'=>$this->input->post('CAaction'),'respCA'=>$this->input->post('respCA'),'CA_date_completion'=>$this->input->post('CA_date_completion'),'proc_root_cause'=>$this->input->post('proc_root_cause'),'escape_root_cause'=>$this->input->post('escape_root_cause'),'responcesibility'=>$this->input->post('responcesibility'),
                    'assign'=>$this->input->post('assign'),'cost_non'=>$this->input->post('cost_non'),'status'=>$status,
                    'dfmea'=>$dfmea, 'pfmea'=>$pfmea,'assoc_prev'=>$assoc_prev,'futuredt_check'=>$future_chck,'date_future_trg'=>$date_future_trg);
//print_r($update_update1);
            //$ntry_data=$this->utilities->insert(array('table'=>'nc_generation','ntry_data'=>$insert_ncgeneration_ntry));
           $nc_gen_no=array('nc_tag_slno'=>$this->input->post('nc_gen_no'));

            $ntry_data=$this->utilities->update(array('table'=>'nc_generation','update_data'=>$update_update1,'update_condition'=>$nc_gen_no));

$why=$this->input->post('why');
            
if(count($why)>0){
  $query="delete  from nc_5why_master where `nc_tag_slno`=".$_POST['uniq_slno']."  ";
  $ntry_data=$this->utilities->getConditionQueryDelete(array('query'=>$query));
}
 for($i=0;$i<count($why);$i++){
    if(strlen(trim($why[$i]))){
         $insert_why=array('nc_tag_slno'=>$this->input->post('uniq_slno'),'why'=>$why[$i],'created_by'=>$this->session->userdata("user_id"));
         $ntry_data=$this->utilities->insert(array('table'=>'nc_5why_master','ntry_data'=>$insert_why));
    }
 }


 $corr_action=$this->input->post('corr_action');
 
if(count($corr_action)>0){
  $query="delete  from nc_ca_action where `nc_tag_slno`=".$_POST['uniq_slno']."  ";
  $ntry_data=$this->utilities->getConditionQueryDelete(array('query'=>$query));
}
for($i=0;$i<count($corr_action);$i++){
    if($corr_action[$i]!=''){
        $date_initiation='0000-00-00';
        if($_POST['date_initiation'][$i]!=''){
            $date_initiation=$_POST['date_initiation'][$i];
        }
        $CA_Target='0000-00-00';
        if($_POST['CA_Target'][$i]!=''){
            $CA_Target=$_POST['CA_Target'][$i];
        }
    $insert_CA=array('corr_action'=>$corr_action[$i],'date_initiation'=>$date_initiation,'CAresponce'=>$_POST['CAresponce'][$i],
      'CA_Target'=>$CA_Target,'CAstatus'=>$_POST['CAstatus'][$i],'CAType'=>$_POST['CAType'][$i],'nc_tag_slno'=>$_POST['uniq_slno'],'created_by'=>$this->session->userdata("user_id"));
    //print_r($insert_CA);

    $ntry_data=$this->utilities->insert(array('table'=>'nc_ca_action','ntry_data'=>$insert_CA));
    }
}


$ve_action=$this->input->post('ve_action');

if(count($ve_action)>0){
  $query="delete  from nc_ve_action where `nc_tag_slno`=".$_POST['uniq_slno']."  ";
  $ntry_data=$this->utilities->getConditionQueryDelete(array('query'=>$query));
}
for($i=0;$i<count($ve_action);$i++){
    if($ve_action[$i]!=''){
    $insert_VE=array('nc_tag_slno'=>$this->input->post('uniq_slno'),'ve_action'=>$ve_action[$i],'ve_respon'=>$_POST['ve_respon'][$i],'ve_status'=>$_POST['ve_status'][$i],'created_by'=>$this->session->userdata("user_id"));
    $ntry_data=$this->utilities->insert(array('table'=>'nc_ve_action','ntry_data'=>$insert_VE));

    }
}


$docno=$this->input->post('docno');
if($this->input->post('dochidden')!='0'){
if(count($docno)>0){
  $query="delete  from nc_prev_action where `nc_tag_slno`=".$_POST['uniq_slno']."  ";
  $ntry_data=$this->utilities->getConditionQueryDelete(array('query'=>$query));
}
}
if($this->input->post('dochidden')!='0'){
for($i=0;$i<count($docno);$i++){
    if($docno[$i]!=''){
    $insert_PREV=array('nc_tag_slno'=>$this->input->post('uniq_slno'),'docno'=>$_POST['docno'][$i],'revno'=>$_POST['revno'][$i],'prev_respon'=>$_POST['prev_respon'][$i],'prev_status'=>$_POST['prev_status'][$i],'doctype'=>$_POST['doctype'][$i],'created_by'=>$this->session->userdata("user_id"));
    //print_r($insert_CA);
    $ntry_data=$this->utilities->insert(array('table'=>'nc_prev_action','ntry_data'=>$insert_PREV));

    }
}
}

$la_details=$this->input->post('la_details');
if(count($la_details)>0){
  $query="delete  from nc_la_action where `nc_tag_slno`=".$_POST['uniq_slno']."  ";
  $ntry_data=$this->utilities->getConditionQueryDelete(array('query'=>$query));
}
for($i=0;$i<count($la_details);$i++){
    if($la_details[$i]!=''){
    $insert_LA=array('nc_tag_slno'=>$this->input->post('uniq_slno'),'proj'=>$_POST['proj'][$i],'la_details'=>$la_details[$i],'la_respon'=>$_POST['la_respon'][$i],'la_status'=>$_POST['la_status'][$i],'created_by'=>$this->session->userdata("user_id"));

    $ntry_data=$this->utilities->insert(array('table'=>'nc_la_action','ntry_data'=>$insert_LA));
    }

}
//print_r($_POST);



        if($this->input->post('maxfive')!=''){
            $partno=$this->input->post('maxfive');
            for($i=1;$i<=$partno;$i++){
                $path=getcwd().'/application/views/attachments/ncattachments/closed/';
                $config['upload_path']=$path;

                $this->load->library('upload',$config);
                $this->upload->initialize($config);

                $field_name = "nc_closing_attach".$i;
                $before=$this->upload->do_upload($field_name);
                $file_data=$this->upload->data();
        $type=array('type'=>'closed','uniq_slno'=>$this->input->post('uniq_slno'));
        $close_file_data=array_merge($file_data,$type);

                $this->utilities->insert(array('table'=>'nc_attachments','ntry_data'=>$close_file_data));


              //print_r($file_data['file_name']);
            }
        }





         $update_close=array('nc_closing_stmt'=>$this->input->post('nc_closing_stmt'),'nc_analysis'=>$this->input->post('nc_analysis'),'date_nc_closer'=>$this->input->post('date_nc_closer'),
            'end_user'=>intval($this->input->post('end_user') ));
         $nc_gen_no=array('nc_tag_slno'=>$this->input->post('nc_gen_no'));
         $ntry_data=$this->utilities->update(array('table'=>'nc_generation','update_data'=>$update_close,'update_condition'=>$nc_gen_no));

          $array=array('nctagno'=>$this->input->post('nc_gen_no'),'title'=>$this->input->post('nc_title'),'ncclosingstmt'=>$this->input->post('nc_closing_stmt'),
                   'responcesibility'=>$this->input->post('responcesibility'),'assign'=>$this->input->post('assign'),'status'=>$status,
             'uniq_slno'=>$this->input->post('uniq_slno'));

          $updateinfo='';
          $updateinfo="Saved Successfully";
                if($this->input->post('req_cl')=='Request To Close NC'){


                    $updateinfo=$this->get_status($status)."--".$this->input->post('nc_gen_no');
                     $this->tohodmail($array);
                     
                     $appdata=array("uniq_slno"=>$this->input->post('nc_gen_no'),"empcode"=>$this->session->userdata("user_id"),
                                    "date"=>date('Y-m-d'),"remarks"=>$this->input->post('nc_closing_stmt'),
                                    "status"=>17);
                     $appdata = $this->security->xss_clean($appdata);
                        $this->ncmodule_model->insertAppHistry($appdata);

                }
                if($array['status']=='9'){
                   $this->tohodmail_resp($array);
                }



         if($ntry_data){
           // echo "your ackno is".$ncmodule_ntry_max;
            redirect('ncmodule/nc_generation_list/?ack='.$updateinfo);
        }

}



function get_domain_name($domain_id){
    $domain_name=$this->utilities->getConditionData(array('table'=>'nc_domain_master',
                'field'=>'Fullname','required_field'=>'Fullname'
         ,'condition'=>' and `domain_id`="'.$domain_id.'" '));
    return $domain_name;
}
function get_category_name($category_id){
    $domain_name=$this->utilities->getConditionData(array('table'=>'nc_category_master',
                'field'=>'category_name','required_field'=>'category_name'
         ,'condition'=>' and `category_id`="'.$category_id.'" '));
    return $domain_name;
}

  function generatepdfNC(){
    //$dc_no=$this->uri->segment(3);


      $nc_gen_num=$this->uri->segment(3);



 $this->load->helper('pdf_helper');
    $value='';
   $addr='';
   $sd_details='';
   $datavalue='123';
   $team='';
   $desc_prob='';
   $contain='';
   $why='';
   $rootcause='';
   $CAPLAN='';
   $CAE='';
   $caVerification='';
   $preventRecurence='';
   $lookAcross='';
   $Sucess='';
   $signature='';
   $nc_closer_date='';
   $nccategory='';
   $teamlead='';
  $k=0;

 $list=$this->ncmodule_model->get_selected_nc($nc_gen_num);



 foreach($list as $nc_gen_list);

$data=$this->ncmodule_model->getfiles($nc_gen_num,'problem_attachment');
 if(count($data)){
     foreach($data as $nc_prob_atta);
     $nc_p=$nc_prob_atta->file_name;
 }else{
     $nc_p="NA";
 }



        $addr.='<table border="0"  style="background-color:#808080;" >';
        $addr.='<tr><th align="center" style="width:80%"><b><u><font size="+4">8D Corrective Action Report</font></u></b></th>
            <th style="width:20%"><img src="'.base_url().'public/images/MedhaR.png" width="65" height="40"></th></tr>';
        $addr.='</table><table><tr><td></td></tr></table>';

   $sd_details.='<table border="1"  style="width:90%;font-size: 10px;">';
   $sd_details.='<tr>
            <td style="width:100px;"><b>NC.N0:</b><br>
            '.$nc_gen_list->nc_tag_slno.'</td>
            <td style="width:300px;"><b>NC Title:</b><br>
            '.$nc_gen_list->nc_title.'</td>
                <td style="width:100px;"><b>NC Opended Date:</b><br>
                '.$this->utilities->getDateFormat($nc_gen_list->date_of_nc,"-","-").'</td>
                    </tr>
       <tr>
       <td><b>NC Observed at<br>(Stage/Process):</b><br>
       '.$this->employeedetails->getDeptName($nc_gen_list->nc_observed_at).'</td>
       <td><b>Product Description:</b><br>
       '.$nc_gen_list->project.'</td>
       <td><b>Tracebility Data:</b><br>
       '.$nc_gen_list->tracebility_no.'</td></tr>
       <tr><td><b>Lot Qty:</b>&nbsp;'.$nc_gen_list->lot_qty.'</td>
        <td><b>Affected Qty:</b>&nbsp;'.$nc_gen_list->aff_qty.'</td>
        <td><b>Defect&nbsp;%:</b>&nbsp;'.$nc_gen_list->def_qty.'</td></tr>';


   $responcebility=explode(",",$nc_gen_list->responcesibility);

        $sd_details.='<tr ><td colspan="3"><div style="margin:10px;"><br><table border="1" style="padding:2px;">
            <tr><th align="center" colspan="3" style="font-size:12px;"><b>Discipline&nbsp;1-&nbsp;Establish Team</b></th></tr>';
        $sd_details.='<tr><td colspan="3"><b>Team Leaders:</b>&nbsp;';
   for($i=0;$i<count($responcebility);$i++)
                {
                    $sd_details.=$this->employeedetails->getName($responcebility[$i])."&nbsp;";
                    if($i<count($responcebility)){
                    $sd_details.="&nbsp;&nbsp;";
                    }
                }
        $sd_details.='</td></tr>';
        $sd_details.='<tr><td colspan="3"><b>Team Members:</b>&nbsp;';

if($nc_gen_list->assign!=''){
 $assign=explode(",",$nc_gen_list->assign);
   for($i=0;$i<count($assign);$i++)
                {
                    $sd_details.=$this->employeedetails->getName($assign[$i])."&nbsp;";
                    if($i<count($assign)){
                    $sd_details.="&nbsp;&nbsp;";
                    }
                }
}else{
    $sd_details.='';
    $assign='';
}
        $sd_details.='</td></tr>';
        $sd_details.='</table></div></td></tr>';
    $desc_prob.='<tr ><td colspan="3"><div style="margin:10px;"><br><table border="1" style="padding:2px;">
        <tr><th align="center" colspan="3" style="font-size:12px;"><b>Discipline&nbsp;2-&nbsp;Describe The Problem</b></th></tr>';
   $desc_prob.='<tr><th align="center"><b>Questions</b></th><th align="center" colspan="2"><b>Answers</b></th></tr>
       <tr><td><b>What is the problem?</b></td><td colspan="2">'.$nc_gen_list->wt_prob.'</td></tr>
       <tr><td><b>When it happend(Date&Time)?</b></td><td colspan="2">'.$nc_gen_list->wh_happend.'</td></tr>
       <tr><td><b>Who detected the problem?</b></td><td colspan="2">'.$nc_gen_list->who.'</td></tr>
       <tr><td><b>How detected?</b></td><td colspan="2">'.$nc_gen_list->how.'</td></tr>
       <tr><td><b>Who is the process owner?</b></td><td colspan="2">'.$nc_gen_list->who_owner.'</td></tr>
       <tr><td><b>Can we detect the defect with the present process:</b></td><td colspan="2">'.$nc_gen_list->detect_with_prasent  .'</td></tr>
      ';
   $desc_prob.='</table></div></td></tr>
       <tr><td colspan="3">Picture of Non conformance(if applicable):&nbsp;'.$nc_p.'</td></tr>';


        $contain.='<tr ><td colspan="3"><div style="margin:10px;"><br><table border="1" style="padding:2px;">
            <tr><th align="center" colspan="3" style="font-size:12px;"><b>Discipline&nbsp;3-&nbsp;Containment Action</b></th></tr>
            <tr><td colspan="3"><br>'.$nc_gen_list->CAaction.'</td></tr>
            <tr><td><b>Resopnsibility:</b>&nbsp;'.$nc_gen_list->respCA.'</td><td colspan="2"><b>Date of Completion:</b>&nbsp;'.$nc_gen_list->CA_date_completion.'</td></tr>';

        $contain.=' <tr><td colspan="3"><b>Analysis Detail:</b><br>';

        $last_insert_id='';
      $historyObserv=$this->ncmodule_model->getObservations($nc_gen_num,$last_insert_id);
      if(count($historyObserv)>0){
         foreach($historyObserv as $observ){
    $k++;
     $contain.=' '.$k.') '.$observ->remarks .'<br>';
 }
      }else{
          $contain.='';
      }
        $contain.='</td></tr></table></div></td></tr>';


         $why.='<tr ><td colspan="3"><div style="margin:10px;"><br><table border="1" style="padding:2px;">
             <tr><th align="center" colspan="3" style="font-size:12px;"><b>Discipline&nbsp;4-&nbsp;Identification of Root Cause Through 5 Why analysis</b></th></tr>
             <tr><td colspan="3"><u><b>Non Conformance:&nbsp;</b></u>'.$nc_gen_list->nc_title.'</td></tr>';
 $list=$this->ncmodule_model->get_why($nc_gen_num);
 $i=0;
 foreach($list as $sublist){
    $i++;
     $why.=' <tr><td colspan="3"><u><b>Why'.$i.'):<br></b></u>'.$sublist->why.'</td></tr>';
 }


        $rootcause.='<tr><td colspan="3"><u><b>Process Root Cause:</b></u><br>'.$nc_gen_list->proc_root_cause.'</td></tr>';

        $rootcause.='<tr><td colspan="3"><u><b>Escape Root Cause:</b></u><br>'.$nc_gen_list->escape_root_cause.'</td></tr>';
        $rootcause.='</table></div></td></tr>';


 $CAPLAN.='<tr ><td colspan="3"><div style="margin:10px;"><br><table border="1" style="padding:2px;">
     <tr><th align="center" colspan="3" style="font-size:12px;"><b>Discipline&nbsp;5-&nbsp;Identification of Corrective Action Plan</b></th></tr>
     <tr><th align="center" colspan="3"><b>CA For Process Root Cause</b></th></tr>
   <tr><td colspan="3"><div style="margin:10px;"><table  border="1" style="padding:2px;" ><tr><th><b>Corrective Action</b></th><th><b>Date of initiation</b></th><th><b>Resopnsibility</b></th><th><b>Target Date</b></th><th><b>Status</b></th></tr>';
 $list=$this->ncmodule_model->get_CAP($nc_gen_num);

 foreach($list as $sublist){

     $CAPLAN.=' <tr><td>'.$sublist->corr_action.'</td><td>'.$this->utilities->getDateFormat($sublist->date_initiation,"-","-").'</td><td>'.$sublist->CAresponce.'</td><td>'.$this->utilities->getDateFormat($sublist->CA_Target,"-","-").'</td><td>'.$sublist->CAstatus.'</td></tr>';
 }
$CAPLAN.='</table></div></td></tr>';


 $CAE.='<tr><th align="center" colspan="3"><b>CA For Escape Root Cause</b></th></tr>
     <tr><td colspan="3"><div style="margin:10px;"><table  border="1" style="padding:2px;" ><tr><th><b>Corrective Action</b></th><th><b>Date of initiation</b></th><th><b>Resopnsibility</b></th><th><b>Target Date</b></th><th><b>Status</b></th></tr>';
 $list=$this->ncmodule_model->get_CAE($nc_gen_num);

 foreach($list as $sublist){

    $CAE.=' <tr><td>'.$sublist->corr_action.'</td><td>'.$this->utilities->getDateFormat($sublist->date_initiation,"-","-").'</td><td>'.$sublist->CAresponce.'</td><td>'.$this->utilities->getDateFormat($sublist->CA_Target,"-","-").'</td><td>'.$sublist->CAstatus.'</td></tr>';
 }
$CAE.='</table></div></td></tr>';
 $CAE.='</table></div></td></tr>';


 $caVerification.='<tr ><td colspan="3"><div style="margin:10px;"><br><table border="1" style="padding:2px;">
     <tr><th align="center" colspan="3" style="font-size:12px;"><b>Discipline&nbsp;6-&nbsp;Verification of Corrective Action</b></th></tr>
<tr><th><b>Action</b></th><th><b>Responbility</b></th><th><b>Status</b></th></tr>';
 $list=$this->ncmodule_model->get_CAV($nc_gen_num);

 foreach($list as $sublist){

     $caVerification.=' <tr><td>'.$sublist->ve_action.'</td><td>'.$sublist->ve_respon.'</td><td>'.$sublist->ve_status.'</td></tr>';
 }

$caVerification.='</table></div></td></tr>';

$nccategory.='<tr><td colspan="3"><b>NC Category:</b>&nbsp;'.$this->get_category_name($nc_gen_list->category_id).'</td>
    </tr>';

$preventRecurence.='<tr><td colspan="3"><div style="margin:10px;"><br><table  border="1" style="padding:2px;" >
    <tr><th align="center" colspan="3" style="font-size:12px;"><b>Discipline&nbsp;7-&nbsp;Prevent Recurrence</b></th></tr>
    <tr><th colspan="3"><b>Update Standards:</b></th></tr>
   <tr><td colspan="3"><div style="margin:10px;"><table  border="1" style="padding:2px;" ><tr><th><b>Doc Type</b></th><th><b>DC.No</b></th><th><b>Rev.No</b></th><th><b>Responsibility</b></th><th><b>Status</b></th></tr>';
 $list=$this->ncmodule_model->get_PREV($nc_gen_num);

 foreach($list as $sublist){

     $preventRecurence.=' <tr><td>'.$sublist->doctype.'</td><td>'.$sublist->docno.'</td><td>'.$sublist->revno.'</td><td>'.$sublist->prev_respon.'</td><td>'.$sublist->prev_status.'</td></tr>';
 }
$preventRecurence.='</table></div></td></tr>';


$lookAcross.='<tr><th align="center" colspan="3"><b>Look Across(Corrective actions applied to other areas to prevent recurrence):</b></th></tr>
   <tr><td colspan="3"><div style="margin:10px;"><table  border="1" style="padding:2px;" ><tr><th><b>Project</b></th><th><b>Details</b></th><th><b>Responsibility</b></th><th><b>Status</b></th></tr>';
 $list=$this->ncmodule_model->get_Look($nc_gen_num);

 foreach($list as $sublist){

     $lookAcross.=' <tr><td>'.$this->get_project($sublist->proj).'</td><td>'.$sublist->la_details.'</td><td>'.$sublist->la_respon.'</td><td>'.$sublist->la_status.'</td></tr>';
 }
$lookAcross.='</table></div></td></tr>';
$lookAcross.='</table></div></td></tr>';


        $Sucess.='<tr><td colspan="3"><div style="margin:10px;"><br><table  border="1" style="padding:2px;" >
            <tr><th align="center" colspan="3" style="font-size:12px;"><b>Discipline&nbsp;8-&nbsp;Communicate Success</b></th></tr>';
        $Sucess.='<tr><td colspan="3"><b>NC Closing Statement:</b><br>
            '.$nc_gen_list->nc_closing_stmt.'</td></tr>';
        $Sucess.='<tr><td colspan="3">Signatures:<br>
            </td></tr>';
        $Sucess.='<tr><td colspan="3">Team Members:&nbsp;';

        if($assign!=''){
   for($i=0;$i<count($assign);$i++)
                {
                    $Sucess.=$this->employeedetails->getName($assign[$i])."&nbsp;";
                    if($i<count($assign)){
                    $Sucess.="&nbsp;&nbsp;";
                    }
                }
        }else{
            $Sucess.="";
        }
        $Sucess.='</td></tr>';

           for($i=0;$i<count($responcebility);$i++)
                {
                    $teamlead.=$this->employeedetails->getName($responcebility[$i])."&nbsp;";
                    if($i<count($responcebility)){
                    $teamlead.="&nbsp;&nbsp;";
                    }
                }


         $Sucess.='<tr><td colspan="3"><div style="margin:10px;"><br><table  border="1" style="padding:2px;" ><tr><th>End User</th><th>Team Leader</th><th>ED-Production</th></tr>';
        $Sucess.='<tr><td>&nbsp;'.$this->employeedetails->getName($nc_gen_list->end_user).'</td><td>'.$teamlead.'</td><td>&nbsp;'.$this->employeedetails->getName('903808').'</td></tr>
           </table></div></td></tr><br>';
       $Sucess.='</table></div></td></tr>';

     $nc_closer_date.='<tr><td colspan="3"><b>Date of NC Closure:</b></td></tr></table>';



   $value=@$sd_details.@$team.@$desc_prob.@$contain.@$why.@$rootcause.@$CAPLAN.@$CAE.@$caVerification.@$nccategory.@$preventRecurence.@$lookAcross.@$Sucess.@$signature.@$nc_closer_date;
   $data['data_value']=$value;
   $data['addr']=@$addr;
    $this->load->view('PDF_NC_8D', $data);
    }


  function status_change(){
      $histDisp='';
      $history='';
      $details='';
       $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

        $titleData['title']="NC Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";

         $nav_tools['dept_master']=$this->utilities->selectionBox(
                array('select_name'=>'deptcode',
                    'select_id'=>'deptcode',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'dept_master'),
                    'table_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
                    'default_condition'=>'dept_master.loc="MSFA"',
                    'condition'=>'',
                    'order_by'=>array(array('dept_master','deptname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
       'select_options_status'=>true

                    ));



         $nav_tools['status_details']=$this->utilities->selectionBox(
                array('select_name'=>'status',
                    'select_id'=>'status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'required'=>true,
                    'tables'=>array(0=>'nc_status_master'),
                    'table_fields'=>array(array('nc_status_master','status'),
                        array('nc_status_master','status_name')),
                    'default_condition'=>'nc_status_master.status<>8 and nc_status_master.status<>9 and nc_status_master.status<16',
                 'condition'=>'',
                    'order_by'=>array(array('nc_status_master','status_name','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_status_master','status_name')),
          'selected_value'=>'',
          'disabled'=>'false',

                     'select_options'=>array(array('nc_status_master',''))
                    ,'debug'=>false,
                    'selected_value'=>'',
          'disabled'=>'flase'

                    ));

$nc_slno=$this->input->get_post('uniqslno');
$list=$this->ncmodule_model->get_selected_generation_list($nc_slno);
            foreach($list as $list_total);
          $nav_tools['list']=$list_total;

$historyData='';
$atta="";
          $last_insert_id='latest';
$historyData=$this->ncmodule_model->getStatusHistory($list_total->uniq_slno,$last_insert_id);
        if(count($historyData)>0){
          foreach($historyData as $histData);
          $histdata=$histData->remarks;

                    
                    if($histData->update_atta!='0' && $histData->update_atta!=""){
                     $atta='<a href="'.base_url().'index.php/ncmodule/update_attdownload/'.urlencode(base64_encode($histData->slno)).'/'.$histData->nc_tag_slno.'">download</a>';
                                     }else{
                     $atta="";
                              }
        }else{
            $histdata='';
        }

           
//echo $histData->update_atta;

          $details.='<tr>
  <td>'.$list_total->nc_tag_slno.'</td>
  <td>'.$list_total->nc_title.'</td>
        <td>'.$list_total->date_of_nc.'</td>
        <td>'.$list_total->target_date.'</td>
        <td><textarea>'.$histdata.'</textarea></td>
        <td>'.$atta.'</td>
  </tr>';
$nav_tools['details']= $details;

$histDisp='';
$last_insert_id='';
$i=0;
             $historyData=$this->ncmodule_model->getStatusHistory($list_total->uniq_slno,$last_insert_id);

foreach($historyData as $histData){
       if($histData->edp_comments!=''){
             $edpcomments=' '.$histData->edp_comments .'<br>
           <b>Responsibility:</b> '.$this->employeedetails->getName($histData->resp_mail).'<br>
           <b>Target Date:</b> '.$histData->resp_target.' ';
             }else{
               $edpcomments='';
             }
  $histDisp.='<tr>
  <!--<td>'.$this->utilities->getDateFormat($histData->date,"-","-").'</td>-->
        <td>'.$histData->timestamp.'</td>
  <td>'.$this->get_status($histData->status).'</td>
            <td><textarea>'.$histData->remarks.'</textarea></td>
            <td >'.$edpcomments.'</td>
            <td ><textarea readonly style="width:100px;">'.$histData->resp_remarks.'</textarea ></td>
  </tr>';

  }

$nav_tools['histDisp']= $histDisp;


//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if(count($employeedetails)>0||$employeedetails!=""){
//        foreach($employeedetails as $employeedetails);
//
//    }
//
//        if(@$employeedetails->rolename!="" ){
            $this->load->view('nc_status_ntry',$nav_tools);

            $this->load->view('footer');
//        }else{
//
//            $this->load->view('error');
//      //  $this->load->view('error');
//            $this->load->view('footer');
//  }
  }



   function Edp_status(){
      $histDisp='';
      $history='';
      $details='';
       $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

        $titleData['title']="NC Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";

         $nav_tools['dept_master']=$this->utilities->selectionBox(
                array('select_name'=>'deptcode',
                    'select_id'=>'deptcode',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>true,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'dept_master'),
                    'table_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
                    'default_condition'=>'dept_master.loc="MSFA"',
                    'condition'=>'',
                    'order_by'=>array(array('dept_master','deptname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
            'select_options_status'=>true

                    ));



         $nav_tools['status_details']=$this->utilities->selectionBox(
                array('select_name'=>'status',
                    'select_id'=>'status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_status_master'),
                    'table_fields'=>array(array('nc_status_master','status'),
                        array('nc_status_master','status_name')),
                    'default_condition'=>'nc_status_master.delete1=0',
                 'condition'=>'',
                    'order_by'=>array(array('nc_status_master','status_name','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_status_master','status_name')),
          'selected_value'=>'',
          'disabled'=>'false',

                     'select_options'=>array(array('nc_status_master',''))
                    ,'debug'=>false,
                    'selected_value'=>'',
          'disabled'=>'flase'

                    ));




           $nav_tools['resp_mail']=  $this->utilities->selectionBox(
                array('select_name'=>'resp_mail',
                    'select_id'=>'resp_mail',
                    'select_width'=>125,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.empcode<>0',
                    'condition'=>' and active_name="A" and `crnt_sts`="1"',
                    /*'condition'=>'',*/
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>true,
                    'search_fields'=>array(array('user_master','empcode'),array('user_master','empname')),
                    'selected_value'=>'',
                    'debug'=>false));




          $ncmodule_ntry_max=$this->utilities->getColMax(array('table_name'=>'ncmodule_ntry', 'column_name'=>'uniq_slno','default_condition'=>'delete1=0', 'condition'=>'','debug'=>false));

$nc_slno=$this->input->get_post('uniqslno');
$list=$this->ncmodule_model->get_selected_generation_list($nc_slno);
            foreach($list as $list_total);
          $nav_tools['list']=$list_total;


              $uniq_slno=$this->uri->segment(3);
            $view_only=$this->uri->segment(4);

         $nav_tools['problem']=$this->getFilename(array('uniq_slno'=>$list_total->uniq_slno,'type'=>'problem_attachment'));

         $nav_tools['closed']=$this->getMultipleFilename(array('uniq_slno'=>$list_total->uniq_slno,'type'=>'closed'));

         $nav_tools['cost_non']=$this->getMultipleFilename(array('uniq_slno'=>$list_total->uniq_slno,'type'=>'cost_att'));

          $nav_tools['update']=$this->getUpdateMultipleFilename(array('uniq_slno'=>$list_total->uniq_slno));
         

          $details.='<tr>
  <td>'.$list_total->nc_tag_slno.'</td>
  <td>'.$list_total->nc_title.'</td>
        <td>'.$list_total->date_of_nc.'</td>
        <td>'.$list_total->target_date.'</td>
  </tr>';
$nav_tools['details']= $details;

$i=0;
$last_insert_id='';
$la_details='';
             $historyData=$this->ncmodule_model->getStatusHistory($list_total->uniq_slno,$last_insert_id);




foreach($historyData as $histData){

    $responcemail=explode(",",$histData->resp_mail);

    $responcebility=explode(",",$list_total->responcesibility);

    $resp_mail=array();
  
    if($histData->resp_mail!='' ){
    for($i=0;$i<count($responcemail);$i++)
                {
                    $resp_mail[]=$this->employeedetails->getName($responcemail[$i]);

                }

               $resp_data=implode(",",$resp_mail);
    }else{

      
        for($i=0;$i<count($responcebility);$i++)
                {
                    $resp_mail[]=$this->employeedetails->getName($responcebility[$i]);

                }

               $resp_data=implode(",",$resp_mail);
    }

     if($histData->edp_comments!=''){
             $edpcomments=' '.$histData->edp_comments .'<br>
           <b>Responsibility:</b> '.$resp_data.'<br>
           <b>Target Date:</b> '.$histData->resp_target.' ';
             }else{
               $edpcomments='';
             }
  $histDisp.='<tr>
  <!--<td>'.$this->utilities->getDateFormat($histData->date,"-","-").'</td>-->
        <td>'.$histData->timestamp.'</td>
  <td>'.$this->get_status($histData->status).'</td>
        <td><textarea>'.$histData->remarks.'</textarea></td>

        <td >'.$edpcomments.'</td>
        <td ><textarea readonly style="width:100px;">'.$histData->resp_remarks.'</textarea ></td>
  </tr>';

  }

$nav_tools['histDisp']= $histDisp;

$last_insert_id=$this->ncmodule_model->getStatuslastinsertId($list_total->uniq_slno);
foreach($last_insert_id as $last_id);
$last_data=$this->ncmodule_model->getStatusHistory($list_total->uniq_slno,$last_id->slno);
//print_r($last_data);
$la_details='';
$last_inser_details='';
if(count($last_data)>0){
foreach($last_data as $last_inser_details);
//print_r($last_inser_details);
if($last_inser_details->edp_comments!=''){


             $respindi=explode(',',$last_inser_details->resp_mail);
             $responcebility=array_unique($respindi);
                $resp_name='';
                for($i=0;$i<count($responcebility);$i++)
                            {
                               $resp_name.=$this->employeedetails->getName($responcebility[$i]);
                                            if($i<(count($responcebility)-1)){
                                                 $resp_name.=",";
                                                                            }
                            }


             $edpcomments=' '.$last_inser_details->edp_comments .'<br>
           <b>Responsibility:</b> '.$resp_name.'<br>
           <b>Target Date:</b> '.$last_inser_details->resp_target.' ';
             }else{
               $edpcomments='';
             }

  $la_details.='<tr>
  <td >'.$last_inser_details->date.'</td>
  <td>'.$this->get_status($last_inser_details->status).'</td>
        <td><textarea readonly id="remarkshis" >'.$last_inser_details->remarks.'</textarea></td>
        <td >'.$edpcomments.'</td>
        <td ><textarea readonly style="width:100px;">'.$last_inser_details->resp_remarks.'</textarea ></td>
        <td><input type="button"  class="form-submit" name="det_but"  id="det_but" value="Edit"></td>
  </tr>';
  $nav_tools['histedit']= $last_inser_details->remarks;
}
$nav_tools['la_details']= $la_details;
$nav_tools['la_total_details']= $last_inser_details;

//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if(count($employeedetails)>0||$employeedetails!=""){
//        foreach($employeedetails as $employeedetails);
//
//    }
//
//        if(@$employeedetails->rolename!="" ){
            $this->load->view('nc_mr_comment_view',$nav_tools);

            $this->load->view('footer');
//        }else{
//
//            $this->load->view('error');
//      //  $this->load->view('error');
//            $this->load->view('footer');
//  }
  }



function status_update(){


    //print_r($_FILES);

    if($_FILES['update_att']['name']!=''){

     $path=getcwd().'/application/views/attachments/ncattachments/update_attachments/';
                    $config['upload_path'] = $path;
                    $config['allowed_types'] = '*';
                     $config['remove_spaces']=false;
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $field_name = "update_att";
                    $this->upload->do_upload($field_name);
                    $file_data=$this->upload->data();
                   $filename=$_FILES['update_att']['name'];
                   //print_r($file_data);
    }else{
        $filename="";
    }



$list_total='';
$array='';
       $insert_status=array('nc_tag_slno'=>$this->input->post('uniq_slno'),'remarks'=>$this->input->post('remarks')."--Status on:".date('d-m-Y'),
                            'status'=>$this->input->post('status'),'date'=>date("Y-m-d"),'update_atta'=>$filename,'created_by'=>$this->session->userdata("user_id"));
       $ntry_data=$this->utilities->insert(array('table'=>'nc_status_history','ntry_data'=>$insert_status));

               if($this->input->post('status')!=''){
                 $update_status=array('status'=>$this->input->post('status'));
                 $nc_gen_no=array('nc_tag_slno'=>$this->input->post('nc_gen_no'));
                 $ntry_data=$this->utilities->update(array('table'=>'nc_generation','update_data'=>$update_status,'update_condition'=>$nc_gen_no));
                  $list=$this->ncmodule_model->get_selected_ncgen_list($nc_gen_no['nc_tag_slno']);
            foreach($list as $list_total);
         $array=array('nctagno'=>$list_total->nc_tag_slno,'title'=>$list_total->nc_title,'ncclosingstmt'=>$list_total->nc_closing_stmt,'responcesibility'=>$list_total->responcesibility,'assign'=>$list_total->assign,'status'=>$this->input->post('status'),
             'uniq_slno'=>$this->input->post('uniq_slno'));
if($this->input->post('status')=='8'){
     //$this->tohodmail($array);



        }
                 }

if($ntry_data){

    echo "successfully updated";
}
}

function update_attdownload(){
         $slno=base64_decode(urldecode($this->uri->segment(3)));
        $tag=$this->uri->segment(4);


//echo $slno;

        $historyData=$this->ncmodule_model->getStatusHistoryatt($tag,$slno);
      
          foreach($historyData as $histData);

         $filename= $histData->update_atta;

        $this->load->helper('download');
    //   $path=file_get_contents(getcwd().'/application/views/attachments/ncattachments/update_attachments/'.$filename);
        //$path=file_get_contents(getcwd().'/application/views/attachments/ncattachments/update_attachments/NC module improvements_15-12-2017.ods');

     //   force_download($filename, $path);
}

function mr_comments_update(){


//print_r($_POST);
$resp_mail=array_values(array_filter($this->input->post('resp')));
$resp_mail=array_unique($resp_mail);
$resp_mail_val=implode(",",$resp_mail);

    if($this->input->post('mr_comm')!=''){
    $this->edp_resp_mail($_POST);
    }
//print_r($resp_mail_val);
//exit;
     if($this->input->post('mr_comm')=='' && $this->input->post('details')==''){
    echo "Data not  updated";
     }else{
    $edpcomment="<b>Comments:</b>".$this->input->post('mr_comm')."<br /><b>Reviewd on:</b>&nbsp;".date("d-m-Y h:i:sa")."";
               if($this->input->post('mr_comm')!=''){
                   $resp_target='0000-00-00';
                   if($this->input->post('resp_target')!=''){
                       $resp_target=$this->input->post('resp_target');
                   }
                 $update_con=array('slno'=>$this->input->post('status_id'));
                 $edp_comments=array('edp_comments'=>$edpcomment,'resp_mail'=>$resp_mail_val,'resp_target'=>$resp_target);
                 $ntry_data=$this->utilities->update(array('table'=>'nc_status_history','update_data'=>$edp_comments,'update_condition'=>$update_con));

                 }else{
                     $update_con=array('slno'=>$this->input->post('status_id'));
                 $edp_comments=array('remarks'=>$this->input->post('details'),'date'=>date("Y-m-d"),'timestamp'=>date("Y-m-d H:i:s"));
                 $ntry_data=$this->utilities->update(array('table'=>'nc_status_history','update_data'=>$edp_comments,'update_condition'=>$update_con));
                 }
                  echo "successfully updated";
                  // $this->load->view('nc_review');
     }

    // exit;

}



function hodprocesslist(){
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        //$data['employeedetails'][0]->empname;
        $data['title']="NC HOD List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);
        $nav_tools['navigation_tabs']="";
       $list=$this->ncmodule_model->get_hod_list();
       //print_r($list);
          $list_display='';
        $i=1;
        if($list!="")
        {
            foreach ($list as $ngeneration_list)
            {

                $responcebility=explode(",",$ngeneration_list->responcesibility);
                $assign=explode(",",$ngeneration_list->assign);
                $cat=explode(",",$ngeneration_list->category_id);

                $list_display.=" <tr>
                    <td>".$ngeneration_list->nc_tag_slno."<br><a href='".base_url()."index.php/ncmodule/hod_edit/".urlencode(base64_encode($ngeneration_list->uniq_slno))."'>EDIT</a></td>
                    <!--<td>".$this->employeedetails->getName($ngeneration_list->empcode)."</td>
                    <td>".$this->employeedetails->getDeptName($ngeneration_list->deptcode)."</td>-->
                    <td>".$this->utilities->getDateFormat($ngeneration_list->date_of_nc,"-","-")."</td>
                    <td>".$ngeneration_list->nc_title."</td>
                    <td>".$this->employeedetails->getDeptName($ngeneration_list->nc_observed_at )."</td>
                    <td>".$ngeneration_list->nc_closing_stmt."</td>";

                  //$list_display.="   <td>".$this->employeedetails->getName($ncrequest_list->responcesibility)."</td>";

                  $list_display.="<td><table border='0'>";
                for($i=0;$i<count($responcebility);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($responcebility[$i])."
                        </tr>";

                }
                $list_display.="</table></td>";

                    $list_display.="
                    <!--<td>".$ngeneration_list->prob_desc."</td>-->
                    <td>".$ngeneration_list->project."</td>
                    <td>".$this->get_domain_name($ngeneration_list->domain_id)."</td>";


                       $list_display.="<td><table border='0'>";
                for($i=0;$i<count($cat);$i++)
                {
                    $list_display.="<tr>".$this->get_category_name($cat[$i])."
                        </tr>";

                }
                $list_display.="</table></td>";


                       $list_display.="<td><table border='0'>";
                for($i=0;$i<count($assign);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($assign[$i])."
                        </tr>";
                }
                $list_display.="</table></td>
                    <td>".$this->utilities->getDateFormat($ngeneration_list->requesteddate,"-","-")."</td>";
                    $list_display.="</tr>";
            }
        }
       $nav_tools['list_display']=$list_display;
//        $employeedetails=$this->session->userdata('employeedetails');
//
//        //print_r($employeedetails);
//       
//        foreach($employeedetails as $employeedetails);
        if($this->session->userdata("user_id")=="900522" || $this->session->userdata("user_id")=="907941"){
            $this->load->view('nc_hod_process_list',$nav_tools);
            $this->load->view('footer');
        }else{
            $this->load->view('error');
            $this->load->view('footer');
        }
}
function hod_edit(){
        $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

          $titleData['session_activate']=$this->utilities->getSession();
        $titleData['session_activate_sts']=1;
        $this->load->view('title',$titleData);

        $nav_tools['navigation_tabs']="";
            $uniq_slno=base64_decode(urldecode($this->uri->segment(3)));
            $list=$this->ncmodule_model->get_selected_generation_list($uniq_slno);
            foreach($list as $list_total);

          $nav_tools['list']=$list_total;
          
          $sublist=$this->ncmodule_model->getAppHis($uniq_slno);
             $history="";
                   $deletbutton='<img id="tr_parent_add_button" class="tr_parent_add_button" title="Add" alt="Add" src="'.base_url().'/public/images/onebit_33.png" style="cursor:pointer;" height="15" width="15"  >';
                $history.="<div id='hist_view' style='display:none; z-index:1000;background-color:#B0C4DE;position:absolute;left:50px; '>
                            <table border='1' cellspaing='0' style='font-size:14px;' width='100%'>
                                <tr>
                                <th>Emp Code</th>
                                <th>Emp Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Remarks<span style='float:right;color:red' onclick='closeHistoryView()'><b>".$deletbutton."</b></span></th>
                                </tr>";
                $statusname="";
                foreach($sublist as $subdata){
                    
                    $statusname=$this->utilities->getConditionData(array('table'=>'nc_status_master',
                                            'field'=>'status_name','required_field'=>'status_name'
                                            ,'condition'=>' and `status`="'.$subdata->status.'" '));
               $history.="<tr>
                                 <td>".$subdata->empcode."</td>
                                 <td>".$this->employeedetails->getName($subdata->empcode)."</td>
                                 <td>".$this->utilities->getDateFormat($subdata->date,"-","-")." </td>
                                 <td>".$statusname."</td>
                                 <td>".$subdata->remarks."</td>
                         </tr>";
                             }
                $history.="</table></div>";
                
         $nav_tools['histry'] ="<span id='history_view' style='cursor:pointer;' onclick='getHistoryView()'><a href='#'>Histry</a></span>".$history."";

//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if($this->session->userdata("user_id")!=''){
//      if(count($employeedetails)>0||$employeedetails!=""){
//                        foreach($employeedetails as $employeedetails);
//           }
//                    }
//                       else{
//                         $employeedetails='';
//                       }
//
//         $uri=$this->uri->segment(4);

        // echo $list_total->end_user."----".$uri;
        //if(@$employeedetails->rolename!="" ){
       if($this->session->userdata("user_id")==900522 || $uri==$this->session->userdata("user_id") || $this->session->userdata("user_id")==907941){
            $this->load->view('nc_hod_edit',$nav_tools);
            $this->load->view('footer');
        }else{
            $this->load->view('error');
      //  $this->load->view('error');
            $this->load->view('footer');
  }
}
function hod_update(){

if($this->session->userdata("user_id")!=''){
    $hod_app_call_date=$this->input->post('actualdate')." ".$this->input->post('actual_time_hh').":".$this->input->post('actual_time_mm').":"."00";
      $nc_gen_no=array('uniq_slno'=>$this->input->post('nc_gen_no'));

       $list=$this->ncmodule_model->get_selected_ncgen_list($nc_gen_no['uniq_slno']);
            foreach($list as $list_total);
     $array=array('hod_status'=>$this->input->post('hod_status'),'hod_remarks'=>$this->input->post('hod_remarks'),'nctagno'=>$list_total->nc_tag_slno,'title'=>$list_total->nc_title,'ncclosingstmt'=>$list_total->nc_closing_stmt,'responcesibility'=>$list_total->responcesibility,'assign'=>$list_total->assign,'review_time'=>$hod_app_call_date,
         'uniq_slno'=>$this->input->post('nc_gen_no'));

     if($this->input->post('hod_status')=='1'){

                 $update_hodata=array('hod_code'=>$this->session->userdata("user_id"),'hod_status'=>$this->input->post('hod_status'),'hod_remarks'=>$this->input->post('hod_remarks'),'hod_approve_date'=>date("Y-m-d h:i:s"));
                 $ntry_data=$this->utilities->update(array('table'=>'nc_generation','update_data'=>$update_hodata,'update_condition'=>$nc_gen_no));

      $this->hodtoedp($array);
     }else{
          if($this->session->userdata("user_id")!=''){
                 $update_hodata=array('hod_code'=>$this->session->userdata("user_id"),'hod_status'=>$this->input->post('hod_status'),'hod_remarks'=>$this->input->post('hod_remarks'));
                 $ntry_data=$this->utilities->update(array('table'=>'nc_generation','update_data'=>$update_hodata,'update_condition'=>$nc_gen_no));
                         }

        $this->hodrespondmail($array);
     }
     
       if($this->input->post('hod_status')=='1'){
         $status="16";
     }else{
         $status="18";
     }
       $appdata=array("uniq_slno"=>$this->input->post('nc_gen_no'),"empcode"=>$this->session->userdata("user_id"),
                                    "date"=>date('Y-m-d'),"remarks"=>$this->input->post('hod_remarks'),
                                    "status"=>$status);
       $appdata = $this->security->xss_clean($appdata);
                        $this->ncmodule_model->insertAppHistry($appdata);
     

 if($ntry_data){
           // echo "your ackno is".$ncmodule_ntry_max;
            redirect('ncmodule/hodprocesslist/?ack='."updated");
        }

}else{
    redirect('ncmodule/hodprocesslist');
}
}
function edp_process_list(){
       $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        //$data['employeedetails'][0]->empname;
        $data['title']="NC Generation List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);
        $nav_tools['navigation_tabs']="";
       $list=$this->ncmodule_model->get_edp_list();
       //print_r($list);
          $list_display='';
        $i=1;
        if($list!="")
        {
            foreach ($list as $ngeneration_list)
            {

                $responcebility=explode(",",$ngeneration_list->responcesibility);
                $assign=explode(",",$ngeneration_list->assign);
                $cat=explode(",",$ngeneration_list->category_id);

                $list_display.=" <tr>
                    <td>".$ngeneration_list->nc_tag_slno."<br><a href='".base_url()."index.php/ncmodule/edp_edit/".urlencode(base64_encode($ngeneration_list->uniq_slno))."'>Edit</a></td>
                    <!--<td>".$this->employeedetails->getName($ngeneration_list->empcode)."</td>
                    <td>".$this->employeedetails->getDeptName($ngeneration_list->deptcode)."</td>-->
                    <td>".$this->utilities->getDateFormat($ngeneration_list->date_of_nc,"-","-")."</td>
                    <td>".$ngeneration_list->nc_title."</td>
                    <td>".$this->employeedetails->getDeptName($ngeneration_list->nc_observed_at )."</td>
                    <td>".$ngeneration_list->nc_closing_stmt."</td>";

                  //$list_display.="   <td>".$this->employeedetails->getName($ncrequest_list->responcesibility)."</td>";

                  $list_display.="<td><table border='0'>";
                for($i=0;$i<count($responcebility);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($responcebility[$i])."
                        </tr>";

                }
                $list_display.="</table></td>";

                    $list_display.="
                    <!--<td>".$ngeneration_list->prob_desc."</td>-->
                    <td>".$ngeneration_list->project."</td>
                    <td>".$this->get_domain_name($ngeneration_list->domain_id)."</td>
                    ";

                    $list_display.="<td><table border='0'>";
                for($i=0;$i<count($cat);$i++)
                {
                    $list_display.="<tr>".$this->get_category_name($cat[$i])."
                        </tr>";

                }
                $list_display.="</table></td>";


                       $list_display.="<td><table border='0'>";
                for($i=0;$i<count($assign);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($assign[$i])."
                        </tr>";
                }
                $list_display.="</table></td>
                    <td>".$this->utilities->getDateFormat($ngeneration_list->requesteddate,"-","-")."</td>";
                    $list_display.="</tr>";
            }
        }
       $nav_tools['list_display']=$list_display;
//        $employeedetails=$this->session->userdata('employeedetails');
//
//        foreach($employeedetails as $employeedetails);
        if($this->session->userdata("user_id")==900038){
            $this->load->view('nc_edp_process_list',$nav_tools);
            $this->load->view('footer');
        }else{
            $this->load->view('error');
            $this->load->view('footer');
        }
}

function edp_edit(){
        $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

        $titleData['session_activate']=$this->utilities->getSession();
        $titleData['session_activate_sts']=1;
        $this->load->view('title',$titleData);

        $nav_tools['navigation_tabs']="";
            $uniq_slno=base64_decode(urldecode($this->uri->segment(3)));
            $list=$this->ncmodule_model->get_selected_generation_list($uniq_slno);
            foreach($list as $list_total);

          $nav_tools['list']=$list_total;
          
           $sublist=$this->ncmodule_model->getAppHis($uniq_slno);
             $history="";
                   $deletbutton='<img id="tr_parent_add_button" class="tr_parent_add_button" title="Add" alt="Add" src="'.base_url().'/public/images/onebit_33.png" style="cursor:pointer;" height="15" width="15"  >';
                $history.="<div id='hist_view' style='display:none; z-index:1000;background-color:#B0C4DE;position:absolute;left:50px; '>
                            <table border='1' cellspaing='0' style='font-size:14px;' width='100%'>
                                <tr>
                                <th>Emp Code</th>
                                <th>Emp Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Remarks<span style='float:right;color:red' onclick='closeHistoryView()'><b>".$deletbutton."</b></span></th>
                                </tr>";
                $statusname="";
                foreach($sublist as $subdata){
                    
                    $statusname=$this->utilities->getConditionData(array('table'=>'nc_status_master',
                                            'field'=>'status_name','required_field'=>'status_name'
                                            ,'condition'=>' and `status`="'.$subdata->status.'" '));
               $history.="<tr>
                                 <td>".$subdata->empcode."</td>
                                 <td>".$this->employeedetails->getName($subdata->empcode)."</td>
                                 <td>".$this->utilities->getDateFormat($subdata->date,"-","-")." </td>
                                 <td>".$statusname."</td>
                                 <td>".$subdata->remarks."</td>
                         </tr>";
                             }
                $history.="</table></div>";
                
         $nav_tools['histry'] ="<span id='history_view' style='cursor:pointer;' onclick='getHistoryView()'><a href='#'>Histry</a></span>".$history."";

//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if($this->session->userdata("user_id")!=''){
//      if(count($employeedetails)>0||$employeedetails!=""){
//                        foreach($employeedetails as $employeedetails);
//           }
//                    }
//                       else{
//                         $employeedetails='';
//                       }

        if($this->session->userdata("user_id")==900038 ){
            $this->load->view('nc_edp_edit',$nav_tools);

            $this->load->view('footer');
        }else{
            $this->load->view('error');
      //  $this->load->view('error');
            $this->load->view('footer');
  }
}
function edp_update(){

    if($this->session->userdata("user_id")!=''){
    $edp_call_date='0000-00-00';
if($this->input->post('edp_status')!='1'){
    $edp_call_date=$this->input->post('actualdate')." ".$this->input->post('actual_time_hh').":".$this->input->post('actual_time_mm').":"."00";
}else{
    $edp_call_date=='0000-00-00';
}
    $nc_gen_no=array('uniq_slno'=>$this->input->post('nc_gen_no'));

       $list=$this->ncmodule_model->get_selected_ncgen_list($nc_gen_no['uniq_slno']);
            foreach($list as $list_total);
         $array=array('edp_status'=>$this->input->post('edp_status'),'edp_remarks'=>$this->input->post('edp_remarks'),'nctagno'=>$list_total->nc_tag_slno,'title'=>$list_total->nc_title,'ncclosingstmt'=>$list_total->nc_closing_stmt,'responcesibility'=>$list_total->responcesibility,'assign'=>$list_total->assign,'edp_call_date'=>$edp_call_date,'uniq_slno'=>$this->input->post('nc_gen_no'));

         if($this->session->userdata("user_id")!=''){

            if($this->input->post('edp_status')!='1'){
                 $update_edpdata=array('edp_code'=>$this->session->userdata("user_id"),'edp_status'=>$this->input->post('edp_status'),'edp_remarks'=>$this->input->post('edp_remarks'),'edp_approve_date'=>date("Y-m-d h:i:s"));
            }else{
                $update_edpdata=array('edp_code'=>$this->session->userdata("user_id"),'status'=>9,'edp_status'=>$this->input->post('edp_status'),'edp_remarks'=>$this->input->post('edp_remarks'),'date_nc_closer'=>date("y-m-d"),'edp_approve_date'=>date("Y-m-d h:i:s"));
            }

                 $ntry_data=$this->utilities->update(array('table'=>'nc_generation','update_data'=>$update_edpdata,'update_condition'=>$nc_gen_no));
                         }

     $this->edprespondmail($array);
     
     
     if($this->input->post('edp_status')=='1'){
         $status="19";
     }else{
         $status="21";
     }
       $appdata=array("uniq_slno"=>$this->input->post('nc_gen_no'),"empcode"=>$this->session->userdata("user_id"),
                                    "date"=>date('Y-m-d'),"remarks"=>$this->input->post('edp_remarks'),
                                    "status"=>$status);
       $appdata = $this->security->xss_clean($appdata);
                        $this->ncmodule_model->insertAppHistry($appdata);


 if($ntry_data){
           // echo "your ackno is".$ncmodule_ntry_max;
            redirect('ncmodule/edp_process_list/?ack='."updated");
        }
    }else{
         redirect('ncmodule/edp_process_list');
    }
}
function nc_resp_entry(){

        $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);
        $titleData['session_activate']=$this->utilities->getSession();
        $titleData['session_activate_sts']=1;
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";

        $id=$this->uri->segment(3);
        $nav_tools['status_id']=$id;


        $resp_remarks=$this->utilities->getConditionData(array('table'=>'nc_status_history',
                'field'=>'resp_remarks','required_field'=>'resp_remarks'
         ,'condition'=>' and `slno`="'.$id.'" '));

        $nav_tools['resdesc']=$resp_remarks;



           $resp_mail=$this->utilities->getConditionData(array('table'=>'nc_status_history',
                'field'=>'resp_mail','required_field'=>'resp_mail'
         ,'condition'=>' and `slno`="'.$id.'" '));


           $nc_id=$this->utilities->getConditionData(array('table'=>'nc_status_history',
                'field'=>'nc_tag_slno','required_field'=>'nc_tag_slno'
         ,'condition'=>' and `slno`="'.$id.'" '));

           $nc_title=$this->utilities->getConditionData(array('table'=>'nc_generation',
                'field'=>'nc_title','required_field'=>'nc_title'
         ,'condition'=>' and `uniq_slno`="'.$nc_id.'" '));

            $resposible=$this->utilities->getConditionData(array('table'=>'nc_generation',
                'field'=>'responcesibility','required_field'=>'responcesibility'
         ,'condition'=>' and `uniq_slno`="'.$nc_id.'" '));
           $uniq_slno=$this->utilities->getConditionData(array('table'=>'nc_generation',
                'field'=>'nc_tag_slno','required_field'=>'nc_tag_slno'
         ,'condition'=>' and `uniq_slno`="'.$nc_id.'" '));

           $resp_name='';
           $responcebility=explode(",",$resposible);
             for($i=0;$i<count($responcebility);$i++)
                {
                    $resp_name.=$this->employeedetails->getName($responcebility[$i])."<br>";

                }


$histDisp='';
$last_insert_id='';
           $historyData=$this->ncmodule_model->getStatusHistory($nc_id,$last_insert_id);
foreach($historyData as $histData){
     if($histData->edp_comments!=''){
         
             $edpcomments=' '.$histData->edp_comments .'<br>
           <b>Responsibility:</b> '.$this->employeedetails->getName($histData->resp_mail).'<br>
           <b>Target Date:</b> '.$histData->resp_target.' ';
             }else{
               $edpcomments='';
             }
  $histDisp.='<tr>
  <!--<td>'.$this->utilities->getDateFormat($histData->date,"-","-").'</td>-->
        <td>'.$histData->timestamp.'</td>
  <td>'.$this->get_status($histData->status).'</td>
        <td><textarea>'.$histData->remarks.'</textarea></td>

        <td >'.$edpcomments.'</td>
        <td ><textarea readonly style="width:100px;">'.$histData->resp_remarks.'</textarea ></td>
  </tr>';

  }

$nav_tools['histDisp']= $histDisp;



$la_details='';
$last_inser_details='';
$last_insert_id=$this->ncmodule_model->getStatuslastinsertId($nc_id);
foreach($last_insert_id as $last_id);
$last_data=$this->ncmodule_model->getStatusHistory($nc_id,$last_id->slno);

if(count($last_data)>0){
foreach($last_data as $last_inser_details);

if($last_inser_details->edp_comments!=''){


             $respindi=explode(',',$last_inser_details->resp_mail);
             $responcebility=array_unique($respindi);
                $resp_name='';
                for($i=0;$i<count($responcebility);$i++)
                            {
                               $resp_name.=$this->employeedetails->getName($responcebility[$i]);
                                            if($i<(count($responcebility)-1)){
                                                 $resp_name.=",";
                                                                            }
                            }

             $edpcomments=' '.$last_inser_details->edp_comments .'<br>
           <b>Responsibility:</b> '.$resp_name.'<br>
           <b>Target Date:</b> '.$last_inser_details->resp_target.' ';
             }else{
               $edpcomments='';
             }

  $la_details.='<tr>
         <td>'.$uniq_slno.'</td>
        <td>'.$nc_title.'</td>
        <td>'.$resp_name.'</td>
  <td >'.$last_inser_details->date.'</td>
  <td>'.$this->get_status($last_inser_details->status).'</td>
        <td><textarea readonly>'.$last_inser_details->remarks.'</textarea></td>
        <td >'.$edpcomments.'</td>
        <td ><textarea readonly style="width:100px;">'.$last_inser_details->resp_remarks.'</textarea ></td>

  </tr>';
}
$nav_tools['la_details']= $la_details;
$nav_tools['la_total_details']= $last_inser_details;



$report8d="<input type='button' name='pdfgen' id='pdfgen' onclick='pdfList($nc_id)' class='form-submit-ajax' value='8D Report'>";
$nav_tools['report8d']= $report8d;
//        $employeedetails=$this->session->userdata('employeedetails');
//        if($this->session->userdata("user_id")!=''){
//      if(count($employeedetails)>0||$employeedetails!=""){
//                        foreach($employeedetails as $employeedetails);
//           }
//                    }
//                       else{
//                         $employeedetails='';
//                       }


//in_array($this->session->userdata("user_id"),$responcebility);


        if($this->session->userdata("user_id")!='' || $this->session->userdata("user_id")==$resp_mail||in_array($this->session->userdata("user_id"),$responcebility)){
            $this->load->view('nc_resp_entry',$nav_tools);
            $this->load->view('footer');
        }else{
            $this->load->view('error');
      //  $this->load->view('error');
            $this->load->view('footer');
  }
}

function nc_resp_update(){



    $resp_desc=$this->input->post('b_resdesc');

  $this->employeedetails->getName($this->session->userdata("user_id"));

    
    $desc=$resp_desc."&#13;&#10;".$this->employeedetails->getName($this->session->userdata("user_id")).":&#13;&#10;Date(".date('d-m-Y H:i:s')."):".$this->input->post('resp_remarks');

    $update_data=array('resp_remarks'=>$desc);
    $statusslno=array('slno'=>$this->input->post('slno'));
//print_r($statusslno);
    $ntry_data=$this->utilities->update(array('table'=>'nc_status_history','update_data'=>$update_data,'update_condition'=>$statusslno));
    // echo "updated Sucessfully";

     $this->respmail_resp($this->input->post('slno'));
     redirect('ncmodule/nc_resp_entry');
}

function nc_reports(){
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        //$data['employeedetails'][0]->empname;
        $data['title']="NC Generation List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);
        $nav_tools['navigation_tabs']="";
        $list=$this->ncmodule_model->get_nc_reports_details_kn();
       //print_r($list);
        $nav_tools['count']=0;
        if(!empty($list)){
             $nav_tools['count']=count($list);
        }
       


        $nav_tools['dept_master']=$this->utilities->selectionBox(
                array('select_name'=>'deptcode',
                    'select_id'=>'deptcode',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'dept_master'),
                    'table_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
                    'default_condition'=>'dept_master.loc="MSFA"',
                    'condition'=>'',
                    'order_by'=>array(array('dept_master','deptname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
       'select_options_status'=>true,
                   'selected_value'=>$this->input->post('deptcode')

                    ));
        $nav_tools['req_details']=$this->utilities->selectionBox(
                array('select_name'=>'empcode',
                    'select_id'=>'empname',
                    'select_width'=>100,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_generation',1=>'user_master'),
                    'table_fields'=>array(array('nc_generation','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'nc_generation.delete1=0 ',
                    'condition'=>' and nc_generation.empcode=user_master.empcode',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('user_master','empname')),
              'selected_value'=>$this->input->post('empcode')
          ));

         $nav_tools['status_details']=$this->utilities->selectionBox(
                array('select_name'=>'status_master[]',
                    'select_id'=>'status_master',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>true,
                    'tables'=>array(0=>'nc_status_master'),
                    'table_fields'=>array(array('nc_status_master','status'),
                        array('nc_status_master','status_name')),
                    'default_condition'=>'nc_status_master.delete1=0',
                 'condition'=>'',
                    'order_by'=>array(array('nc_status_master','status_name','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_status_master','status_name')),
          'selected_value'=>'',
          'disabled'=>'false',
                     'select_options'=>array(array('nc_status_master',''))
                    ,'debug'=>false,
                    'selected_value'=>'',
        'disabled'=>'flase'
                    ));

           $nav_tools['domain']=$this->utilities->selectionBox(
                array('select_name'=>'domain_id',
                    'select_id'=>'domain_id',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_domain_master'),
                    'table_fields'=>array(array('nc_domain_master','domain_id'),
                        array('nc_domain_master','Fullname')),
                    'default_condition'=>'nc_domain_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('nc_domain_master','Fullname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_domain_master','domain_id'),
                        array('nc_domain_master','Fullname')),
              'select_options_status'=>true,
                   'selected_value'=>$this->input->post('domain_id'),
                    ));


                 $nav_tools['project']=$this->utilities->selectionBox(array('select_name'=>'project[]',
                    'select_id'=>'project',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>true,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project'),
                      array('projects','project')),
                    'default_condition'=>'projects.delete1=0',
                    'condition'=>" and `ecm_sts`<>'ECM'",
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('project')));


          $req=$this->ncmodule_model->get_resp();
$req_name=array();
foreach($req as $responcecodes){
$recode=explode(",",$responcecodes->responcesibility);
  for($i=0;$i<count($recode);$i++)
                {
                    $req_name[]=$recode[$i];

                }

}
$resp_list=array_unique($req_name);
//print_r($resp_list);
$nav_tools['req_details2']=$resp_list;






          $list_display='';

        $j=0;
        if($list!="")
        {
            foreach ($list as $ngeneration_list)
            {
                $j++;
                $responcebility=explode(",",$ngeneration_list->responcesibility);
                $assign=explode(",",$ngeneration_list->assign);

                $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                    $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

               $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays=$kpidates;

                $last_insert_id='';
                $historyData='';
                $histDispvalue='';
                $historyData_view='';

                 $historyData=$this->ncmodule_model->getStatusHistory($ngeneration_list->uniq_slno,$last_insert_id);

                foreach($historyData as $histData){

                       $histDispvalue.='<tr>
                        <!--<td>'.$this->utilities->getDateFormat($histData->date,"-","-").'</td>-->
                        <td>'.$histData->timestamp.'</td>
                        <td>'.$this->get_status($histData->status).'</td>
                         <td ><textarea style="width:120px;">'.$histData->remarks.'</textarea></td>
                        <td>'.$histData->edp_comments.'</td>
                        <td>'.$histData->resp_remarks.'</td>
                        </tr>';
                        }
                        
                        $sublist=$this->ncmodule_model->getAppHis($ngeneration_list->uniq_slno);
             $history="";
                   // $deletbutton='<img id="tr_parent_add_button" class="tr_parent_add_button" title="Add" alt="Add" src="'.base_url().'/public/images/onebit_33.png" style="cursor:pointer;" height="15" width="15"  >';

                $history.="<div id='hist_view".$j."' class='modal hide fade' style='margin-top:200px;'>
                        <div class='modal-header' >
                         <button type='button' class='close' data-dismiss='modal' aria-hidden='true'>&times;</button>
                        <div class='modal-body' style='max-height:180px;overflow-y:scroll;min-height:auto;'>
                            <table id='dtBasicexample".$j."' border='1' class='display' cellspacing='0' style='width:100%;font-family:arial;font-size:12px;'>
                            <thead>
                                <tr style='background: purple;color: white;font-size:12px;font-family:arial;'>
                                <th>Emp Code</th>
                                <th>Emp Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Remarks<span style='float:right;color:red' onclick='closeHistoryView($j)'></span></th>
                                </tr></thead>";
                $statusname="";
                foreach($sublist as $subdata){
                    
                    $statusname=$this->utilities->getConditionData(array('table'=>'nc_status_master',
                                            'field'=>'status_name','required_field'=>'status_name'
                                            ,'condition'=>' and `status`="'.$subdata->status.'" '));
               $history.="<tr>
                                 <td>".$subdata->empcode."</td>
                                 <td>".$this->employeedetails->getName($subdata->empcode)."</td>
                                 <td>".$this->utilities->getDateFormat($subdata->date,"-","-")." </td>
                                 <td>".$statusname."</td>
                                 <td>".$subdata->remarks."</td>
                         </tr>";
                             }
                $history.="</table>
                          </div></div></div>";

                
         // $histry ="<span id='history_view' style='cursor:pointer;' onclick='getHistoryView($j)'><a href='#'>Histry</a></span>".$history."";
          $hist_dis="";
                 if(count($sublist)>0){
                     $hist_dis="<br><div id='link-container'>
                                <a id='history_view".$j."' onclick='getHistoryView(".$j.")' style='cursor:pointer;color:blue;'>History</a>
                             </div>".$history;
                 }
                    
                       $historyData_view.=' 
                                <div id="showHis'.$j.'" class="modal hide fade" style="margin-top:200px;width:65%;">
                        <div class="modal-header" >
                         <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <div class="modal-body" style="max-height:200px;overflow-y:scroll;min-height:auto;">
                                    
                                    <table id="dtBasicexamples'.$j.'" border="1" cellspacing="0" style="width:100%;">
                                    <thead style="">
                                        <tr style="background: purple;color: white;font-size:12px;font-family:arial;">

                                            <th>Date</th>
                                            <th>Status</th>
                                            <th >Details</th>
                                            <th>ED-P Comments</th>
                                            <th>Action Plan Status</th>
                                        </tr></thead>
                                      '.$histDispvalue.'
                                    </table>
                          </div></div></div>';
                          

                        $hist_dis1="";
                 if(count($historyData)>0){
                     $hist_dis1="<br><div id='link-container'>
                                <a id='history".$j."' onclick='gethis(".$j.")' style='cursor:pointer;color:blue;'>History view</a>
                             </div>".$historyData_view;
                 }   

                       $reopen_reson="";
                       if($ngeneration_list->prev_nc!='' &&  $ngeneration_list->prev_nc!='0' && $ngeneration_list->reopen_reson!=''){
                           $reopen_reson="<p  style='display:none;' id='reopen_reas$j' >".$ngeneration_list->reopen_reson."</p>";
                       }

                $list_display.=" <tr style='background:#EAF8EB;text-align:left;'>
                    <td>".$j."</td>
                    <td>".$this->utilities->getDateFormat($ngeneration_list->date_of_nc,"-","-")."</td>
                    <td><span  onmouseover=showdata($j) onmouseout=showdataclose($j)>".$ngeneration_list->nc_tag_slno."<br>".$reopen_reson."</span></td>
                    <td>".$ngeneration_list->nc_title."</td>
                    <td>".$this->employeedetails->getDeptName($ngeneration_list->nc_observed_at )."</td>";

                  //$list_display.="   <td>".$this->employeedetails->getName($ncrequest_list->responcesibility)."</td>";

                  $list_display.="<td><table border='0'>";
                for($i=0;$i<count($responcebility);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($responcebility[$i])."
                        </tr>";

                }
                $list_display.="</table></td>";

                    $list_display.="<td>".$this->utilities->getDateFormat($ngeneration_list->target_date,"-","-")."</td>
                    <td>".$ngeneration_list->project."</td>
                    <td>".$this->get_domain_name($ngeneration_list->domain_id)."</td>
                   <!-- <td>".$this->get_category_name($ngeneration_list->category_id)."</td>-->
                    <td>".$noofdays."</td>";
                       $list_display.="<!--<td><table border='0'>";
                for($i=0;$i<count($assign);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($assign[$i])."
                        </tr>";
                }
                $list_display.="</table></td>-->
                    <td>".$this->get_status($ngeneration_list->status)."<br />".$hist_dis1."</td><td>".$this->utilities->getDateFormat($ngeneration_list->date_nc_closer,"-","-")."<br>$hist_dis</td>
                    <td>
                    <!--<a href='".base_url()."index.php/ncmodule/nc_generation_edit/$ngeneration_list->uniq_slno/view'>View</a><br><br>-->
                    <input type='button' name='pdfgen' id='pdfgen' onclick='pdfList($ngeneration_list->uniq_slno)' class='form-submit-ajax' value='8D Report'></td>

                        </tr>";
                   //$list_display.=" <td><a href='".base_url()."index.php/ncmodule/nc_generation_edit/$ngeneration_list->uniq_slno'>Edit</a></td></tr>";
            }
        }
       $nav_tools['list_display']=$list_display;



//        $employeedetails=$this->session->userdata('employeedetails');
//
//        foreach($employeedetails as $employeedetails);
// $auth=$this->utilities->authrization('NC',$this->session->userdata("user_id"));
//        if(@$employeedetails->rolename!=""){
            $this->load->view('nc_report_view',$nav_tools);
            $this->load->view('footer');
//        }else{
//            $this->load->view('error');
//            $this->load->view('footer');
//        }
}
function delg_edit(){
  
      $nav_tools['navigation_tabs']="";
      $nc_tag_slno=$this->uri->segment(3);
      // echo $nc_tag_slno;
      // exit;
      $last_insert_id='latest';$hist_remarks='';
             $historyData=$this->ncmodule_model->getStatusHistory($nc_tag_slno,$last_insert_id);
                if(count($historyData)>0){
                              foreach($historyData as $histData);
                               $hist_remarks=$histData->remarks;
                              
                              //$hist_remarks="<textarea>".$histData->remarks."</textarea>";
                              $hist_remarks=$histData->remarks;
                }
                              else{
                  $hist_remarks='';
               }
      // $nav_tools['nc_tag_slno']=$nc_tag_slno;
      $nav_tools['hist_remarks']=$hist_remarks;
      
       $list=$this->ncmodule_model->get_selected_generation_list($nc_tag_slno);
            foreach($list as $list_total);
          $nav_tools['list']=$list_total;


      echo $this->load->view('nc_ed-p update',$nav_tools);

}


function nc_review(){
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        //$data['employeedetails'][0]->empname;
        $data['title']="NC Generation List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);
        $nav_tools['navigation_tabs']="";
        $list=$this->ncmodule_model->get_nc_reports_details();
       //print_r($list);
        $nav_tools['count']=count((array)$list);
        $nav_tools['dept_master']=$this->utilities->selectionBox(
                array('select_name'=>'deptcode',
                    'select_id'=>'deptcode',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'dept_master'),
                    'table_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
                    'default_condition'=>'dept_master.loc="MSFA"',
                    'condition'=>'',
                    'order_by'=>array(array('dept_master','deptname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
        'select_options_status'=>true,
                    'selected_value'=>$this->input->post('deptcode')

                    ));
        $nav_tools['req_details']=$this->utilities->selectionBox(
                array('select_name'=>'empcode',
                    'select_id'=>'empname',
                    'select_width'=>100,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_generation',1=>'user_master'),
                    'table_fields'=>array(array('nc_generation','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'nc_generation.delete1=0 ',
                    'condition'=>' and nc_generation.empcode=user_master.empcode',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('user_master','empname')),
        'selected_value'=>$this->input->post('empcode')
          ));

       $nav_tools['status_details']=$this->utilities->selectionBox(
                array('select_name'=>'status_master[]',
                    'select_id'=>'status_master',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>true,
                    'tables'=>array(0=>'nc_status_master'),
                    'table_fields'=>array(array('nc_status_master','status'),
                        array('nc_status_master','status_name')),
                    'default_condition'=>'nc_status_master.delete1=0',
                 'condition'=>'',
                    'order_by'=>array(array('nc_status_master','status_name','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_status_master','status_name')),
          'selected_value'=>'',
          'disabled'=>'false',
                     'select_options'=>array(array('nc_status_master',''))
                    ,'debug'=>false,
                    'selected_value'=>'',
        'disabled'=>'flase'
                    ));

          $nav_tools['project']=$this->utilities->selectionBox(array('select_name'=>'project[]',
                    'select_id'=>'project',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>true,
                    'tables'=>array(0=>'projects'),
                    'table_fields'=>array(array('projects','project'),
                      array('projects','project')),
                    'default_condition'=>'projects.delete1=0',
                    'condition'=>" and `ecm_sts`<>'ECM'",
                    'order_by'=>array(array('projects','project','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('project')));

                   $req=$this->ncmodule_model->get_resp();
                $req_name=array();
                foreach($req as $responcecodes){
                $recode=explode(",",$responcecodes->responcesibility);
                  for($i=0;$i<count($recode);$i++)
                                {
                                    $req_name[]=$recode[$i];

                                }

                }
                $resp_list=array_unique($req_name);

                 $sub_name=array();
                foreach($req as $responcecodes){
                $recode=explode(",",$responcecodes->assign);
                  for($i=0;$i<count($recode);$i++)
                                {
                                    $sub_name[]=$recode[$i];

                                }

                }
                $sub_list=array_unique($sub_name);
                //print_r($resp_list);
                $nav_tools['req_details2']=$resp_list;
                $nav_tools['sub_ass_list']=$sub_list;






          $list_display='';

        $j=0;
        if($list!="")
        {
            foreach ($list as $ngeneration_list)
            {
			$j++;
                $responcebility=explode(",",$ngeneration_list->responcesibility);
                $assign=explode(",",$ngeneration_list->assign);
              $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                    $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

               // $datediff=$date2-$date1;
               // $noofdays=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays=$kpidates;

                $historyData='';

                $last_insert_id='latest';
             $historyData=$this->ncmodule_model->getStatusHistory($ngeneration_list->uniq_slno,$last_insert_id);
                if(count($historyData)>0){
                              foreach($historyData as $histData);
                               $hist_remarks=$histData->remarks;
                              // $hist_remarks="<textarea>".$histData->remarks."</textarea>";
                              $hist_remarks=$histData->remarks;
                }else{
                    $hist_remarks='';
                }

            if($ngeneration_list->status=='9'){
                $color="bgcolor='#90EE90'";
            }else{
                $color="";
            }

                $list_display.="<tr $color>
                    <td>".$j."</td>
                    <td>".$this->utilities->getDateFormat($ngeneration_list->date_of_nc,"-","-")."</td>
                    <td>".$ngeneration_list->nc_tag_slno."
                      <br><a href='javascript:;' onclick='getthirdparty(".$ngeneration_list->uniq_slno.")'>Update</a> </td>

                    <td>".$ngeneration_list->nc_title."</td>
                    <td>".$this->get_status($ngeneration_list->status)."</td>
                    
                    <td><a  href='#ex".$ngeneration_list->nc_tag_slno."' rel='modal:open'>".substr($hist_remarks, 0, 15)."</a><div id='ex".$ngeneration_list->nc_tag_slno."' class='modal'  ><b style='color:purple;font-family:arial;font-size:16px;'>".$ngeneration_list->nc_tag_slno.":&nbsp&nbsp</b><b style='color:purple;font-family:arial;font-size:16px;'>".$ngeneration_list->nc_title."</b>&nbsp&nbsp<a href='javascript:;' onclick='getthirdparty(".$ngeneration_list->uniq_slno.")'  style='font-size:20px;'>Update/ comments</a><textarea style='width:900px;height:400px;font-family:arial;font-size:14px;'>".$hist_remarks."</textarea></div>
                    </td>";
                  //$list_display.="   <td>".$this->employeedetails->getName($ncrequest_list->responcesibility)."</td>";

                  $list_display.="<td><table border='0'>";
                for($i=0;$i<count($responcebility);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($responcebility[$i])."
                        </tr>";

                }
                $list_display.="</table></td>
                    <td>$noofdays</td>";

                //     $list_display.="
                //    <td>".$this->utilities->getDateFormat($ngeneration_list->date_nc_closer,"-","-")."</td>
                //    <td>".$this->employeedetails->getDeptName($ngeneration_list->nc_observed_at )."</td>
                //    <td>".$this->utilities->getDateFormat($ngeneration_list->target_date,"-","-")."</td>
                //     <td>".$ngeneration_list->project."</td>
                //     <td>".$this->get_domain_name($ngeneration_list->domain_id)."</td>
                //     <td>".$this->get_category_name($ngeneration_list->category_id)."</td>
                //     ";
                //        $list_display.="<td><table border='0'>";
                // for($i=0;$i<count($assign);$i++)
                // {
                //     $list_display.="<tr>".$this->employeedetails->getName($assign[$i])."
                //         </tr>";
                // }
                
                if($ngeneration_list->status=="9"){
                    $repoen=" <a href='".base_url()."index.php/ncmodule/nc_request_list/reopen/".urlencode(base64_encode($ngeneration_list->uniq_slno))."'>Reopen</a><br><br>";
                }else{
                   $repoen=""; 
                }
                // <input type='button' name='pdfgen' id='pdfgen' onclick='pdfList($ngeneration_list->uniq_slno)' class='form-submit-ajax' value='8D Report'>
                
                // $list_display.="</table></td>
                //     // <td>
                $list_display.="<td>
               ".@$repoen."
                <a href='".base_url()."index.php/ncmodule/nc_generation_edit/".urlencode(base64_encode($ngeneration_list->uniq_slno))."/view'>View</a><br><br>
                        
                        <a href='".base_url()."index.php/ncmodule/pdff/".urlencode(base64_encode($ngeneration_list->uniq_slno))."'>8D Report</a></td></tr>"
                        ;
                   //$list_display.=" <td><a href='".base_url()."index.php/ncmodule/nc_generation_edit/$ngeneration_list->uniq_slno'>Edit</a></td></tr>";
            }
        }
       $nav_tools['list_display']=$list_display;
//        $employeedetails=$this->session->userdata('employeedetails');
//
//        foreach($employeedetails as $employeedetails);
 $auth=$this->utilities->authrization('NC',$this->session->userdata("user_id"));
        if($auth>0){
            $this->load->view('nc_review',$nav_tools);
            $this->load->view('footer');
        }else{
            $this->load->view('error');
            $this->load->view('footer');
        }
}
function pdff()
{
         $this->load->helper('pdf_helper');
         $string="";
         $uniq=base64_decode(urldecode($this->uri->segment(3)));
         $row=$this->ncmodule_model->get_selected_generation_list($uniq);
         $nc_gen_num=$uniq;
         foreach($row as $ro)
         {
            $nc_gen_list=$ro;
            // print_r($nc_gen_list);
            // exit;
         }

         // $this->utilities->getDateFormat(
  
        $string.="<table border=1 width='600' >";
        $data['a']="asdasd";
$dept=$this->ncmodule_model->getDeptname1($nc_gen_list->nc_observed_at);

$lox=$this->ncmodule_model->getLocationName($nc_gen_list->loctn);
// $name=$this->employeedetails->getName($nc_gen_list->responcesibility);
// getName
// exit;
 // echo $lox;
 // exit;
        $string.='<tr>
            <td ><br /><b>NC.N0:</b>&nbsp;'.$nc_gen_list->nc_tag_slno.'</td>
            <td ><b>NC Title:</b><br/>
            '.$nc_gen_list->nc_title.'</td>
                <td ><br /><b>NC Opended Date:</b>&nbsp;'.$this->utilities->getDateFormat($nc_gen_list->date_of_nc,"-","-").'</td>
                    </tr>
       <tr>
       <td><b>NC Observed at &nbsp;(Stage/Process):</b>&nbsp;&nbsp;'.$lox.'=>'
       .$dept.'</td>
       <td><b>Product Description:</b>&nbsp;'.$nc_gen_list->project.'</td>
       <td><b>Tracebility Data:</b>&nbsp;'.$nc_gen_list->tracebility_no.'</td></tr>
       <tr><td><b>Lot Qty:</b>&nbsp;'.$nc_gen_list->lot_qty.'</td>
        <td><b>Affected Qty:</b>&nbsp;'.$nc_gen_list->aff_qty.'</td>
        <td><b>Defect&nbsp;%:</b>&nbsp;'.$nc_gen_list->def_qty.'</td></tr>';
        $responcebility=explode(",",$nc_gen_list->responcesibility);
         $string.='<tr ><td colspan="3" ><div ><br/>&nbsp;<table border="1" style=" width:99.6%">
                        <tr><th align="center"  style="font-size:12px;background-color:#ccc;"><b>DISCIPLINE-1</b></th><th colspan="2" align="center" style="font-size:12px;background-color:#ccc;"><b>Establish Team</b></th></tr>';
                        $string.='<tr><td colspan="3"><b>Team Leaders:</b>&nbsp;';

        for($i=0;$i<count($responcebility);$i++)
                                {
                                    $string.=$this->employeedetails->getName($nc_gen_list->responcesibility)."&nbsp;";
                                    if($i<(count($responcebility)-1)){
                                    $string.=", &nbsp;&nbsp;";
                                    }
                                }
                            $string.='</td></tr>';

                            $string.='<tr><td colspan="3"><b>Team Members:</b>&nbsp;';

                            if($nc_gen_list->assign!=''){
                             $assign=explode(",",$nc_gen_list->assign);
                               for($i=0;$i<count($assign);$i++)
                                            {
                                                $string.=$this->employeedetails->getName($assign[$i])."&nbsp;";
                                                if($i<(count($assign)-1)){
                                                $string.=",&nbsp;&nbsp;";
                                                }
                                            }
                            }else{
                                $string.='';
                                $assign='';
                            }
                                    $string.='</td></tr>';
        $string.='</table></div></td></tr>';
		$nc_p='';
		$file_n=$this->ncmodule_model->get_status_histo($uniq,'problem_attachment');
		// print_r($file_n);
		// echo $this->input->post('ncno');
		// exit;
		foreach ($file_n as $nc_prob_atta) {
			$nc_=$nc_prob_atta->file_name;
		}
		if(isset($nc_)){
     $nc_p=$nc_prob_atta->file_name;
 			}else{
     	$nc_p="N/A";
 			}


        $string.='<tr ><td colspan="3"><div ><br/>
            <table border="1" style="width:99.6%">
                        <tr><th align="center"  style="font-size:12px;background-color:#ccc;"><b>DISCIPLINE-2</b></th><th colspan="2" align="center"  style="font-size:12px;background-color:#ccc;"><b>Describe The Problem</b></th></tr>';
                       $string.='<tr><th align="center"><b>Questions</b></th><th align="center" colspan="2"><b>Answers</b></th></tr>
                       <tr><td><b>What is the problem?</b></td><td colspan="2">'.$nc_gen_list->wt_prob.'</td></tr>
                       <tr><td><b>When it happend(Date&Time)?</b></td><td colspan="2">'.$nc_gen_list->wh_happend.'</td></tr>
                       <tr><td><b>Who detected the problem?</b></td><td colspan="2">'.$nc_gen_list->who.'</td></tr>
                       <tr><td><b>How detected?</b></td><td colspan="2">'.$nc_gen_list->how.'</td></tr>
                       <tr><td><b>Who is the process owner?</b></td><td colspan="2">'.$nc_gen_list->who_owner.'</td></tr>
                       <tr><td><b>Can we detect the defect with the present process:</b></td><td colspan="2">'.$nc_gen_list->detect_with_prasent.'</td></tr>
                       <tr><td><b>Cost of Non conformance(if applicable):</b></td><td colspan="2">'.$nc_gen_list->cost_non.'</td></tr>
                       <tr><td><b>Picture of Non conformance(if applicable):</b></td><td colspan="2">'.$nc_p.'</td></tr>
                      ';
      $string.='</table></div></td></tr>
                  ';
 $string.='<tr ><td colspan="3"><div ><br/>&nbsp;<table border="1" style=" width:99.6%">
            <tr><th align="center"  style="font-size:12px;background-color:#ccc;"><b>DISCIPLINE&nbsp;3</b></th><th colspan="2" align="center" style="background-color:#ccc;"><b>&nbsp;Containment Action</b></th></tr>
            <tr><td colspan="3" align="center"><br/>'.$nc_gen_list->CAaction.'</td><br/></tr>
            <tr><td ><b>Resopnsibility:</b>&nbsp;'.$nc_gen_list->respCA.'</td><td colspan="2" ><b>Date of Completion:</b>&nbsp;'.$nc_gen_list->CA_date_completion.'</td></tr>';
    $string.='<tr><td colspan="3"><b>Analysis Detail:</b><br/>';
    $string.='Refer Analysis History Attached</td></tr></table></div></td></tr>';
    $string.='<tr>
                <td colspan="3">
                <div>
                    <table border="1" style="width:99.6%">
                    <tr>
                        <th align="center" style="font-size:12px;background-color:#ccc;"><b>DISCIPLINE-4</b></th>
                        <th colspan="2" align="center" style="font-size:12px;background-color:#ccc;"><b>Identification of Root Cause Through Why Why Analysis</b>
                        </th>
                    </tr>
                    <tr>
                        <td colspan="3"><u><b>Non Conformance:&nbsp;</b></u>'.$nc_gen_list->nc_title.'</td>
                    </tr>'
                    ;
        $list=$this->ncmodule_model->get_why($nc_gen_num);
        $i=0;
        foreach($list as $sublist)
        {     
              $i++;
              $string.=' <tr><td colspan="3"><u><b>Why'.$i.'):<br/></b></u>'.$sublist->why.'</td></tr>';
        }
 $string.=' <tr>
                <td colspan="3"><u><b>Process Root Cause:</b></u><br/>'.$nc_gen_list->proc_root_cause.'</td>
            </tr>';
$string.='<tr>
             <td colspan="3"><u><b>Escape Root Cause:</b></u><br/>'.@$nc_gen_list->escape_root_cause.'</td>
          </tr>';
        
$string.='</table></div></td></tr>';

 // $list=$this->ncmodule_model->get_why($nc_gen_num);
        // $i=0;
        // foreach($list as $sublist)
        // {     
        //       $i++;
        //       $string.=' <tr><td colspan="3"><u><b>Why'.$i.'):<br/></b></u>'.$sublist->why.'</td></tr>';
        // }
// $this->utilities->getDateFormat($nc_gen_list->date_of_nc,"-","-")
     $string.='<tr ><td colspan="3"><div ><br/>&nbsp;<table border="1" style="width:99.6%">
                     <tr><th align="center"  style="font-size:12px;background-color:#ccc;"><b>DISCIPLINE-5</b></th><th align="center" colspan="2" style="font-size:12px;background-color:#ccc;"><b>Identification of Corrective Action Plan</b></th></tr>
                     <tr><th align="center" colspan="3"><b>CA For Process Root Cause</b></th></tr>
                     <tr><td colspan="3"><div style="margin:10px;"><table  border="1" style="padding:2px;" ><tr><th width="40%" align="center"><b>Corrective Action</b></th><th width="15%" align="center"><b>Date of initiation</b></th><th width="15%" align="center"><b>Resopnsibility</b></th><th width="15%" align="center"><b>Target Date</b></th><th width="15%" align="center"><b>Status</b></th></tr>';
                 $list=$this->ncmodule_model->get_CAP($nc_gen_num);
                  foreach($list as $sublist){
                     //print_r($sublist);
                      $string.='<tr><td width="40%">'.$sublist->corr_action.'</td><td width="15%">'.$this->utilities->getDateFormat($sublist->date_initiation,"-","-").'</td><td width="15%">'.$sublist->CAresponce.'</td><td width="15%">'.$this->utilities->getDateFormat($sublist->CA_Target,"-","-").'</td><td width="15%">'.$sublist->CAstatus.'</td></tr>';
                 }
       $string.='</table></div></td></tr>';
        $string.='<tr><th align="center" colspan="3"><b>CA For Escape Root Cause</b></th></tr>
                     <tr><td colspan="3"><div style="margin:10px;"><table  border="1" style="padding:2px;" ><tr><th width="40%" align="center"><b>Corrective Action</b></th><th width="15%" align="center"><b>Date of initiation</b></th><th width="15%" align="center"><b>Resopnsibility</b></th><th width="15%" align="center"><b>Target Date</b></th><th width="15%" align="center"><b>Status</b></th></tr>';
                 $list=$this->ncmodule_model->get_CAE($nc_gen_num);
                 // $list=get_CAE($nc_gen_num);

                 foreach($list as $sublist){

                     $string.=' <tr><td width="40%">'.$sublist->corr_action.'</td><td width="15%">'.$this->utilities->getDateFormat($sublist->date_initiation,"-","-").'</td><td width="15%">'.$sublist->CAresponce.'</td><td width="15%">'.$this->utilities->getDateFormat($sublist->CA_Target,"-","-").'</td><td width="15%">'.$sublist->CAstatus.'</td></tr>';
                 }
     $string.='</table></div></td></tr>';
     $string.='</table></div></td></tr>';

      $string.='<tr ><td colspan="3"><div ><br/>&nbsp;<table border="1" style="width:99.6%">
                             <tr><th align="center"  style="font-size:12px;background-color:#ccc;"><b>DISCIPLINE-6</b></th><th align="center" colspan="2" style="font-size:12px;background-color:#ccc;"><b>Verification of Corrective Action</b></th></tr>
                        <tr><th  align="center"><b>Action</b></th><th width="25%" align="center"><b>Responsibility</b></th><th width="25%" align="center"><b>Status</b></th></tr>';
                         $list=$this->ncmodule_model->get_CAV($nc_gen_num);
                          foreach($list as $sublist){
                             $string.=' <tr><td >'.$sublist->ve_action.'</td><td width="25%">'.$sublist->ve_respon.'</td><td width="25%">'.$sublist->ve_status.'</td></tr>';
                         }

     $string.='</table></div></td></tr>';
     $string.='<tr><td colspan="3"><b>NC Category:</b>&nbsp;'.$this->ncmodule_model->get_category_name($nc_gen_list->category_id).'</td></tr>';
     /** caVerification  end **/

      /** preventRecurence  end **/
     $pfma='';
     $dfmea='';
     if($nc_gen_list->pfmea!='' && $nc_gen_list->pfmea!='0'){
         $pfma="&nbsp;&nbsp;PFMEA:&nbsp;yes ";
     }
     if($nc_gen_list->dfmea !='' && $nc_gen_list->dfmea !='0'){
     $dfmea="&nbsp;&nbsp;DFMEA:&nbsp;yes";
     }

     $string.='<tr><td colspan="3"><div ><br/>&nbsp;<table  border="1" style="width:99.6%">
                            <tr><th align="center"  style="font-size:12px;background-color:#ccc;"><b>DISCIPLINE-7</b></th><th align="center" colspan="2" style="font-size:12px;background-color:#ccc;"><b>Prevent Recurrence</b></th></tr>
                            <tr><th colspan="3"><b>Update Standards:</b>'.$dfmea.''.$pfma.' </th></tr>
                           <tr><td colspan="3"><div style="margin:10px;"><table  border="1" style="padding:2px;" ><tr><th align="center"><b>Doc Type</b></th><th align="center"><b>DC.No</b></th><th align="center"><b>Rev.No</b></th><th align="center"><b>Responsibility</b></th ><th align="center"><b>Status</b></th></tr>';


$list=$this->ncmodule_model->get_PREV($nc_gen_num);
                         foreach($list as $sublist){
                             $string.=' <tr><td>'.$sublist->doctype.'</td><td>'.$sublist->docno.'</td><td>'.$sublist->revno.'</td><td>'.$sublist->prev_respon.'</td><td>'.$sublist->prev_status.'</td></tr>';
                         }
    $string.='</table></div></td></tr>';

      /** preventRecurence  end **/


   /** look across  start **/
    $string.='<tr><th align="center" colspan="3"><b>Look Across(Corrective actions applied to other areas to prevent recurrence):</b></th></tr>
                   <tr><td colspan="3"><div style="margin:10px;"><table  border="1" style="padding:2px;" ><tr><th align="center"><b>Project</b></th><th align="center"><b>Details</b></th><th align="center"><b>Responsibility</b></th><th align="center"><b>Status</b></th></tr>';
                 $list=$this->ncmodule_model->get_Look($nc_gen_num);
                foreach($list as $sublist){
                     $string.=' <tr><td>'.$this->ncmodule_model->get_project($sublist->proj).'</td><td>'.$sublist->la_details.'</td><td>'.$sublist->la_respon.'</td><td>'.$sublist->la_status.'</td></tr>';
                 }
$string.='</table></div></td></tr>';
$string.='</table></div></td></tr>';
 /** look across  end **/

/** sucess  start **/
       $string.='<tr><td colspan="3"><div ><br/>&nbsp;<table  border="1" style="width:99.6%" >
            <tr><th align="center"  style="font-size:12px;background-color:#ccc;"><b>DISCIPLINE-8</b></th><th align="center" colspan="2" style="font-size:12px;background-color:#ccc;"><b>Communicate Success</b></th></tr>';
       $string.='<tr><td colspan="3"><b>NC Closing Statement:</b><br/>
            '.$nc_gen_list->nc_closing_stmt.'</td></tr>';
       // $string.='<tr><td colspan="3">Signatures:<br/>
       //      </td></tr>';
       $string.='<tr><td colspan="3">Team Members:&nbsp;';

// print_r($string);
// exit;

$assign=explode(",",$nc_gen_list->assign);
        if($assign!=''){
   for($i=0;$i<count($assign);$i++)
                {
                   $string.=$this->employeedetails->getName($assign[$i])."&nbsp;";
                    if($i<(count($assign)-1)){
                   $string.=",&nbsp;&nbsp;";
                    }
                }
        }else{
           $string.="";
        }
       $string.='</td></tr>';
       $teamlead='';
        $responcebility=explode(",",$nc_gen_list->responcesibility);
           for($k=0;$k<count($responcebility);$k++)
                {

                    $teamlead.=$this->employeedetails->getName($responcebility[$k])."&nbsp;";
                    if($k<(count($responcebility)-1)){
                    $teamlead.=", &nbsp;&nbsp;";
                    }
                }

                if($nc_gen_list->date_nc_closer!='0000-00-00'){
                    $edp=$this->employeedetails->getName(900038);
                   
                }else{
                    $edp='';
                   
                }

        $string.='<tr><td colspan="3"><div ><br/><table  border="1" style="width:99.6%" ><tr><th align="center">End User</th><th align="center">Team Leader</th><th align="center">ED-Production</th></tr>';
       $string.='<tr><td>&nbsp;'.$this->employeedetails->getName($nc_gen_list->end_user).'</td><td>'.$teamlead.'</td><td>&nbsp;'.$edp.'</td></tr>
           </table></div></td></tr><br/>';
      $string.='</table></div></td></tr>';

     $string.='<tr><td colspan="3"><b>Date of NC Closure:</b>&nbsp;'.$this->utilities->getDateFormat($nc_gen_list->date_nc_closer,"-","-") .'</td></tr>';
/**sucess  end **/
$string.='</table>';
$string.='<tcpdf method="AddPage"/>';

$string.='<table border="1" style="width:100%"  >';
//$string.='<tcpdf method="AddPage"/>';
$string.='<tr><th colspan="4" align="center">Intentionally Left Blank</th></tr>';
$string.='<tcpdf method="AddPage"/>';

$string.='<tr><th  colspan="4" align="center"><b>Analysis History</b></th></tr>';
 // $pdf->AddPage('L');
$string.='<tr>
			<th align="center" style="width:10%"><b>Date</b></th>
			<th align="center" style="width:10%"><b>Status</b></th>
			<th align="center" style="width:60%" ><b>Remarks</b></th>
			<th align="center" style="width:10%"><b>ED-P comments</b></th>
			<th align="center" style="width:10%"><b>Action Plan/Status</b></th>
		</tr>';
$list=$this->ncmodule_model->get_status_history1($nc_gen_num);
 foreach($list as $history_data){


//$string.='<tr><td width="10%">'.$history_data['date'].'</td><td width="20%">'.get_status($history_data['status']).'</td><td width="60%">"'.$history_data['remarks'].'"</td><td width="10%">'.$history_data['edp_comments'].'</td></tr>';
$string.="<tr>
			<td>".$this->utilities->getDateFormat($history_data->date,"-","-")."</td>
			<td>".$this->ncmodule_model->get_status($history_data->status)."</td>
			<td><pre>".htmlspecialchars($history_data->remarks)."</pre></td>
			<td >".$history_data->edp_comments."</td>
			<td >".$history_data->resp_remarks."</td>
		</tr>";


}
$string.='</table>';

    if($nc_gen_list->prev_nc!='' &&  $nc_gen_list->prev_nc!='0' && $nc_gen_list->reopen_reson!=''){
$string.='<br/><br/><br/><table>';
$string.='<tr><td><b>NC Reopen Remarks:</b>'.$nc_gen_list->reopen_reson.'</td></tr>';
$string.='</table>';
}
        $data['string']=$string;
        $data['filename']="8D";

            
   // print_r($data);
   //      exit;


    $this->load->view('ncmodule_pdf',$data);
}

function nc_statistics(){
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        //$data['employeedetails'][0]->empname;
        $data['title']="NC Generation List";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);
        $nav_tools['navigation_tabs']="";

       //print_r($list);
$nav_tools['count']='';

        $nav_tools['dept_master']=$this->utilities->selectionBox(
                array('select_name'=>'deptcode',
                    'select_id'=>'deptcode',
                    'select_width'=>150,
                    'select_size'=>3,
                    'required'=>false,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'dept_master'),
                    'table_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
                    'default_condition'=>'dept_master.loc="MSFA"',
                    'condition'=>'',
                    'order_by'=>array(array('dept_master','deptname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('dept_master','deptcode'),
                        array('dept_master','deptname')),
        'select_options_status'=>true,
                    'selected_value'=>$this->input->post('deptcode')

                    ));
        $nav_tools['req_details']=$this->utilities->selectionBox(
                array('select_name'=>'empcode',
                    'select_id'=>'empname',
                    'select_width'=>100,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_generation',1=>'user_master'),
                    'table_fields'=>array(array('nc_generation','empcode'),
                        array('user_master','empname')),
                    'default_condition'=>'nc_generation.delete1=0 ',
                    'condition'=>' and nc_generation.empcode=user_master.empcode',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('user_master','empname')),
              'selected_value'=>$this->input->post('empcode')
          ));






         $nav_tools['status_details']=$this->utilities->selectionBox(
                array('select_name'=>'status',
                    'select_id'=>'status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'nc_status_master'),
                    'table_fields'=>array(array('nc_status_master','status'),
                        array('nc_status_master','status_name')),
                    'default_condition'=>'nc_status_master.delete1=0',
                    'condition'=>'',
                    'order_by'=>array(array('nc_status_master','status_name','ASC')),
                    'search'=>false,
                    'search_fields'=>array(array('nc_status_master','status_name')),
          'selected_value'=>'',
          'disabled'=>'false',

                     'select_options'=>array(array('nc_status_master',''))
                    ,'debug'=>false,
                    'selected_value'=>'',
       'disabled'=>'flase'

                    ));

 $req=$this->ncmodule_model->get_resp();
$req_name=array();
foreach($req as $responcecodes){
$recode=explode(",",$responcecodes->responcesibility);
  for($i=0;$i<count($recode);$i++)
                {
                    $req_name[]=$recode[$i];

                }

}
$resp_list=array_unique($req_name);
$nav_tools['req_details2']=$resp_list;



          $list_display='';

        $j=0;


    if($this->uri->segment(3)=='show'){
        $list=$this->ncmodule_model->get_nc_reports();

        $nav_tools['count']=count($list);
        if($list!="")
        {
            foreach ($list as $ngeneration_list)
            {
$j++;
                $responcebility=explode(",",$ngeneration_list->responcesibility);
                $assign=explode(",",$ngeneration_list->assign);
                $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                     $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

                //$datediff=$date2-$date1;
                //$noofdays=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays=$kpidates;

                $list_display.=" <tr>
                    <td>".$j."</td>
                    <td>".$this->utilities->getDateFormat($ngeneration_list->date_of_nc,"-","-")."</td>
                    <td>".$ngeneration_list->nc_tag_slno."</td>
                    <td>".$ngeneration_list->nc_title."</td>
                    <!--<td>".$ngeneration_list->nc_details."</td>-->
                    <td>".$this->get_status($ngeneration_list->status)."</td>
                    <td>".$this->utilities->getDateFormat($ngeneration_list->date_nc_closer,"-","-")."</td>
                    <td>".$noofdays."</td>
                    ";

                  //$list_display.="   <td>".$this->employeedetails->getName($ncrequest_list->responcesibility)."</td>";

                  $list_display.="<td><table border='0'>";
                for($i=0;$i<count($responcebility);$i++)
                {
                    $list_display.="<tr>".$this->employeedetails->getName($responcebility[$i])."
                        </tr>";

                }
                $list_display.="</table></td>
                    <td><input type='button' name='pdfgen' id='pdfgen' onclick='pdfList($ngeneration_list->uniq_slno)' class='form-submit-ajax' value='8D Report'></td></tr>";
            }
        }

    }


       if($this->uri->segment(3)=='mr'){
$status=$this->input->post("status");
if($status==''){
$resp=$this->ncmodule_model->get_nc_reports_mr();
//print_r($resp);
//exit;
$responsible=array();
foreach($resp as $responce){
$responcebility=explode(",",$responce->responcesibility);
  for($i=0;$i<count($responcebility);$i++)
                {
                    $responsible[]=$responcebility[$i];

                }

}
$resp_persons=array_unique($responsible);

$j=0;

foreach($resp_persons as $sub_assign){
  $j++;
  $noofdays=array();
  $status='=9';
  $ncss=$this->ncmodule_model->get_noofnc_closed($sub_assign,$status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                     //$curr=date("Y-m-d");
                     $curr=$ngeneration_list->date_of_nc;
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }
                //$datediff=$date2-$date1;
                //$noofdays[]=floor($datediff/(60*60*24));
                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

               // print_r($ncno);

}
//print_r(($noofdays));
if(count($noofdays)!='0'){
$closeavg=array_sum($noofdays)/count($noofdays);
}else{
    $closeavg='';
}



$noofdays=array();
  $status='!=9';
  $ncss=$this->ncmodule_model->get_noofnc($sub_assign,$status);
  //print_r($ncss);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);

    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
//                    $curr=date("Y-m-d");
//                     $date2=strtotime($curr);

                     $curr=$this->utilities->getDateFormat($this->input->post('end_date'),"-","-");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

                //$datediff=$date2-$date1;
               // $noofdays[]=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}

if(count($noofdays)!='0'){
$not_completed_avg=array_sum($noofdays)/count($noofdays);
}else{
$not_completed_avg='';
}



$noofdays=array();
  $ncss=$this->ncmodule_model->get_comp_close();
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                    $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

                //$datediff=$date2-$date1;
                //$noofdays[]=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}

if(count($noofdays)!='0'){
$irres_per_avg=array_sum($noofdays)/count($noofdays);
}else{
    $irres_per_avg='';
}

 $prev=$this->ncmodule_model->get_count_prev_irstatus($sub_assign);
foreach($prev as $previous);


$status='';

$list=$this->ncmodule_model->get_nc_reports_total($sub_assign,$status);
foreach($list as $data);
$status='=9';
$list2=$this->ncmodule_model->get_nc_close_total($sub_assign,$status);
foreach($list2 as $data2);



$status='!=9';
$list3=$this->ncmodule_model->get_nc_reports_total($sub_assign,$status);
foreach($list3 as $data3);



$ncclosedopen=$this->ncmodule_model->get_KPI_All_previous_greater_resonsible($sub_assign);

foreach($ncclosedopen as $future);




$ncreopen=$this->ncmodule_model->get_ncreopen($sub_assign);
//print_r($ncreopen);
foreach($ncreopen as $reopen);
$reopent=$reopen->reopentotal;

if($this->session->userdata("user_id")=="903808"){
//echo $data3->total."--".$previous->previous."--".$data2->total."--".$future->future."<br>";
}
//$nohandle=$data->total+$previous->previous+$data2->total;
$nohandle=$data3->total+$previous->previous+$data2->total+$future->future;
//echo $data3->total."--".$previous->previous."--".$data2->total."<br>";
//$nohandle=$data->total;
$avg_of_nc_close=round(((intval($closeavg)*12)/365),2);
$avg_of_nc_not_close=round(((intval($not_completed_avg)*12)/365),2);
$companyavg=round((($irres_per_avg*12)/365),2);


@$capability=($data2->total*100)/$nohandle;

if($avg_of_nc_close!='0'){
$performance=($companyavg*100)/$avg_of_nc_close;
$performance=round($performance,2);
}else{
    $performance='';
}

if($performance!=''&&$performance!='100'){
@$leading=($performance-100)/$nohandle;
$leading=round($leading,2);
}
else{
    $leading='';
}

$stillopen=$nohandle-$data2->total;


if($data2->total==0){
    $avg_of_nc_close=0;
}

  $list_display.=" <tr>
                    <td>".$j."</td>
                    <td>".$sub_assign."</td>
                    <td>".$this->employeedetails->getName($sub_assign)."</td>
                    <td>".$data->total."</td>
                    <td>".$nohandle."</td>
                    <td>".$reopent."</td>
                    <td>".$data2->total."</td>
                    <td>".$avg_of_nc_close."</td>
                    <td>".$stillopen."</td>
                    <td>".$avg_of_nc_not_close."</td>
                    <td>".@$capability."</td>
                    <td>".$companyavg."</td>
                    <td>".$performance."</td>
                    <td>".$leading."</td>

                  </tr>";

}

       }else{
         $list_display.="";
       }
}


       if($this->uri->segment(3)=='kpi'){

$status=$this->input->post("status");
if($status==''){
           $noofdays=array();
           $status='=9';
  $ncss=$this->ncmodule_model->get_all_kpi_nc_closed($status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                    $curr=date("Y-m-d");
                    $date2=strtotime($curr);
                    $enddate=$curr;
                }

                //$datediff=$date2-$date1;
                //$noofdays[]=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
if(count($noofdays)!='0'){
$irres_per_avg=array_sum($noofdays)/count($noofdays);
}else{
    $irres_per_avg='';
}


       $noofdays=array();
           $status='!=9';
           $future=" or (`status`=9 and `date_nc_closer` > '".$this->utilities->getDateFormat($this->input->post('end_date'),"-","-")."') ";

           $futur_less=" and `status`!=9 and `date_of_nc` <= '".$this->utilities->getDateFormat($this->input->post('end_date'),"-","-")."' ";

           $status=$status.$futur_less.$future;
           $ncss=$this->ncmodule_model->get_all_kpi_nc($status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($this->utilities->getDateFormat($this->input->post('end_date'),"-","-"));
                $enddate=$this->input->post('end_date');
                }else{
                    //$curr=date("Y-m-d");
                    $curr=$this->utilities->getDateFormat($this->input->post('end_date'),"-","-");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));
                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
if(count($noofdays)!='0'){
$pending=array_sum($noofdays)/count($noofdays);
}else{
    $pending='';
}

    $status='';
    $list=$this->ncmodule_model->get_KPI_All($status);
   // print_r($list);
foreach($list as $data);
$total=$data->total;

    $list4=$this->ncmodule_model->get_KPI_All_previous();
foreach($list4 as $data4);
$previous=$data4->previous;


 $list5=$this->ncmodule_model->get_KPI_All_previous_greater();
foreach($list5 as $data5);
$future=$data5->future;

$status='=9';
$list2=$this->ncmodule_model->get_KPI_All_COMP($status);
foreach($list2 as $data2);
$completed=$data2->total;

$status='!=9';
$list3=$this->ncmodule_model->get_KPI_All($status);
foreach($list3 as $data3);



$list4=$this->ncmodule_model->get_KPI_All_Open();
foreach($list4 as $data4);

$sub_assign="";
$ncreopen=$this->ncmodule_model->get_ncreopen($sub_assign);
//print_r($ncreopen);
foreach($ncreopen as $reopen);
$reopent=$reopen->reopentotal;
//echo $data4->total;
$no_of_nc_handled=$data4->total+$completed+$future;
//$no_of_nc_handled=$total+$previous+$future+$completed;
//$no_of_nc_handled=$no_of_nc_handled-$total;
//echo $total."-".$previous."-".$future;
$notcompleted=$no_of_nc_handled-$completed;

@$capability=round(($completed*100)/$no_of_nc_handled,2);

$average=round(($irres_per_avg*12)/365,2);

$average_pending=round(($pending*12)/365,2);
  $list_display.=" <tr>
                    <td>1</td>
                    <td>".$this->input->post('start_date')."</td>
                    <td>".$this->input->post('end_date')."</td>
                    <!--<td>".$notcompleted."</td>-->
                    <td>".$total."</td>
                    <td>".$no_of_nc_handled."</td>
                    <td>".$reopent."</td>
                    <td>".$completed."</td>
                    <td>".@$capability."</td>
                    <td>".$notcompleted."</td>
                    <td>".$average."</td>
                    <td>".$average_pending."</td>
                  </tr>";
       }else{
          $list_display.="";
       }

}

//if($this->uri->segment(3)=='op_nc'){
//    $status="!=9";
//    $ncs=$this->ncmodule_model->get_all_kpi_nc($status);
//    print_r($ncs);
//    foreach($ncs as $each_nc){
//          $list_display.=" <tr>
//                    <td>".$j."</td>
//                    <td>".$each_nc['responcesibility']."</td>
//                    <td>".$each_nc['responcesibility']."</td>
//                    <td>".$each_nc['responcesibility']."</td>
//                    <td>".$avg_of_nc_close."</td>
//                  </tr>";
//   }
//}

   if($this->uri->segment(3)=='op_nc'){

$resp=$this->ncmodule_model->get_nc_reports_openncs();

$responsible=array();
foreach($resp as $responce){

$responsible[]=$responce->responcesibility;
//$responcebility=explode(",",$responce->responcesibility);
//  for($i=0;$i<count($responcebility);$i++)
//                {
//                    $responsible[]=$responcebility[$i];
//
//                }

}

$resp_persons=array_unique($responsible);
//$resp_persons=$responsible;



$j=0;

foreach($resp_persons as $sub_assign){
  $j++;


  //echo $sub_assign."<br>";
  $noofdays=array();
  $status='=9';
  $ncss=$this->ncmodule_model->get_noofnc($sub_assign,$status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
               if($ngeneration_list->date_nc_closer!='0000-00-00'){
                 $date2=strtotime($ngeneration_list->date_nc_closer);
                 $enddate=$this->input->post('end_date');
                }else{
                    $curr=date("Y-m-d");
                    $date2=strtotime($curr);
                    $enddate=$curr;
                }

//               $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));
                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
if(count($noofdays)!='0'){
$closeavg=array_sum($noofdays)/count($noofdays);
}else{
    $closeavg='';
}


$noofdays=array();
  $status='!=9';
  $ncss=$this->ncmodule_model->get_noofnc_open($sub_assign,$status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($this->utilities->getDateFormat($this->input->post('end_date'),"-","-"));
                $enddate=$this->input->post('end_date');
                }else{
                     $curr=$this->utilities->getDateFormat($this->input->post('end_date'),"-","-");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
//echo array_sum($noofdays);
if(count($noofdays)!='0'){
$not_completed_avg=array_sum($noofdays)/count($noofdays);
}else{
    $not_completed_avg='';
}
$noofdays=array();
  $ncss=$this->ncmodule_model->get_comp_close();
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                }else{
                    $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                }

                $datediff=$date2-$date1;
                $noofdays[]=floor($datediff/(60*60*24));

}

if(count($noofdays)!='0'){
$irres_per_avg=array_sum($noofdays)/count($noofdays);
}else{
    $irres_per_avg='';
}

 $prev=$this->ncmodule_model->get_count_prev($sub_assign);
foreach($prev as $previous);


$status='';
    $list=$this->ncmodule_model->get_nc_reports_total($sub_assign,$status);
foreach($list as $data);
$status='=9';
$list2=$this->ncmodule_model->get_nc_reports_total($sub_assign,$status);
foreach($list2 as $data2);
$status='!=9';
$list3=$this->ncmodule_model->get_nc_reports_total_openc($sub_assign,$status);
//print_r($list3);

$totalopen=array();
$tag_slno='';
foreach($list3 as $data3){
    $totalopen[]=$data3->nc_tag_slno;
    $tag_slno.=$data3->nc_tag_slno.",";
}
$count_open=count($totalopen);

//echo $previous->previous;
$nohandle=$data->total+$previous->previous;
//$nohandle=$data->total;
$avg_of_nc_close=round((($closeavg*12)/365),2);
$avg_of_nc_not_close=round((($not_completed_avg*12)/365),2);
$companyavg=round((($irres_per_avg*12)/365),2);

@$capability=($data2->total*100)/$data->total;

if($avg_of_nc_close!='0'){
$performance=($companyavg*100)/$avg_of_nc_close;
}else{
    $performance='';
}

if($performance!=''&&$performance!='100'&& $data->total!='0'){
$leading=($performance-100)/$data->total;
}
else{
    $leading='';
}

$sub_display='';

$responcebility=explode(",",$sub_assign);
  for($i=0;$i<count($responcebility);$i++)
                {
                    $sub_display.=$this->employeedetails->getName($responcebility[$i])."";
                                  if($i<(count($responcebility)-1)){
                                    $sub_display.=", &nbsp;&nbsp;";
                                    }
                }


 $final_avg=round(($not_completed_avg*12)/365,2);

$dataopenc="(".$tag_slno.")";

  $list_display.=" <tr>
                    <td>".$j."</td>
                    <td>".$sub_assign."</td>
                    <td>".$sub_display."</td>";
    $list_display.="<td>".$count_open."<textarea>".$dataopenc."</textarea></td>
                    <td>".$final_avg."</td>

                  </tr>";

}
    }





       $nav_tools['list_display']=$list_display;
//        $employeedetails=$this->session->userdata('employeedetails');
//
//        foreach($employeedetails as $employeedetails);
 $auth=$this->utilities->authrization('NC',$this->session->userdata("user_id"));
        if($auth>0||$this->session->userdata("user_id")=='900038'){
            $this->load->view('nc_statistics',$nav_tools);
            $this->load->view('footer');
        }else{
            $this->load->view('error');
            $this->load->view('footer');
        }
}

function NClogReport(){
  
        set_time_limit(120);
        $this->load->library("PHPExcel");
        $phpExcel = new PHPExcel();
        $prestasi = $phpExcel->setActiveSheetIndex(0);
        //merger
        $phpExcel->getActiveSheet()->mergeCells('A1:I1');
        //manage row hight
        $phpExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);
        //style alignment
        $styleArray = array('alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                                                 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,),);
        $phpExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);  $phpExcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);

        //border
        $styleArray1 = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));

        //background
        $styleArray12 = array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => 'FFEC8B',),),);

        //freeepane
        $phpExcel->getActiveSheet()->freezePane('A3');
        //coloum width
        $phpExcel->getActiveSheet()->getColumnDimension('A')->setWidth(4.1);
        $phpExcel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
        $phpExcel->getActiveSheet()->getColumnDimension('K')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('N')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('P')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('R')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('S')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('T')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('U')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('V')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('W')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('X')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(4.5);

        $prestasi->setCellValue('A1', 'NC Log Report');
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray1);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray12);
        $prestasi->setCellValue('A2', 'Slno');
        $prestasi->setCellValue('B2', 'Date Of Nc');
        $prestasi->setCellValue('C2', 'NC No');
        $prestasi->setCellValue('D2', 'NC Title');
        $prestasi->setCellValue('E2', 'NC Obesrved at');
        $prestasi->setCellValue('F2', 'Responsibility');
        $prestasi->setCellValue('G2', 'Target Date');
        $prestasi->setCellValue('H2', 'Project');
        $prestasi->setCellValue('I2', 'Domain');
        $prestasi->setCellValue('J2', 'Category');
        $prestasi->setCellValue('K2', 'Ageing Of NC');
        //$prestasi->setCellValue('L2', 'Sub Assignee');
        $prestasi->setCellValue('L2', 'Status');
        $prestasi->setCellValue('M2', 'Details');
        $prestasi->setCellValue('N2', 'Action');
        $prestasi->setCellValue('O2', 'Root Cause');
        $prestasi->setCellValue('P2', 'Action Taken');
        $prestasi->setCellValue('Q2', 'Date Of Close');

         //$data=$this->ncmodule_model->get_nc_reports();
        //print_r($data);
//$data=$this->ncmodule_model->get_nc_reports_details_kn();

        $data=$this->ncmodule_model->get_nc_reports_details();

$list_display='';
$sub_display='';

        $no=0;
        $rowexcel = 2;
        $totCompsPerLot=0;

        foreach($data as $row)
        {

            $responcebility=explode(",",$row->responcesibility);
            $list_display='';
                  for($i=0;$i<count($responcebility);$i++)
                {
                    $list_display.=$this->employeedetails->getName($responcebility[$i]);
                    if(count($responcebility)-1){
                    $list_display.=",";
                    }
                }

                        $assign=explode(",",$row->assign);
                  for($i=0;$i<count($assign);$i++)
                {
                    $sub_display.=$this->employeedetails->getName($assign[$i]);

                }


                 $date1=strtotime($row->date_of_nc);
                if($row->date_nc_closer!='0000-00-00'){
                $date2=strtotime($row->date_nc_closer);
                $enddate=$row->date_nc_closer;
                }else{
                     $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

                //$datediff=$date2-$date1;
                //$noofdays=floor($datediff/(60*60*24));
                $kpidates=$this->associatemodel->kpidates($row->date_of_nc,$enddate);
                $noofdays=$kpidates;

                            $histCAPDisp='';
               $historyCAPData=$this->ncmodule_model->get_CAP($row->uniq_slno);
                 foreach($historyCAPData as $histCAPData){
                    $histCAPDisp=$histCAPData->corr_action;

                    }
                $histCAEDisp='';
                             $historyCAEData=$this->ncmodule_model->get_CAE($row->uniq_slno);
                     foreach($historyCAEData as $histCAEData){
                        $histCAEDisp=$histCAEData->corr_action;

                        }

                        $totaldisplay="Root Cause: ".$row->proc_root_cause."\n Action Taken:".$row->nc_closing_stmt;

                        $trootcause="Process Root Cause: ".$row->proc_root_cause."\n Escape Root Cause: ".$row->escape_root_cause;

                      $edpcomments="";

                        $last_insert_id=$this->ncmodule_model->getStatuslastinsertId($row->uniq_slno);
                        foreach($last_insert_id as $last_id);
                        $last_data=$this->ncmodule_model->getStatusHistory($row->uniq_slno,$last_id->slno);
                        //print_r($last_data);
                        $la_details='';
                        $last_inser_details='';
                        if(count($last_data)>0){
                        foreach($last_data as $last_inser_details);

              if($last_inser_details->edp_comments!=''){
                           $respindi=explode(',',$last_inser_details->resp_mail);
                           $responcebility=array_unique($respindi);
                              $resp_name='';
                              for($i=0;$i<count($responcebility);$i++)
                                          {
                                             $resp_name.=$this->employeedetails->getName($responcebility[$i]);
                                                          if($i<(count($responcebility)-1)){
                                                               $resp_name.=",";
                                                                                          }
                                          }


                           $edpcomments=' '.$last_inser_details->edp_comments .'<br>
                         <b>Responsibility:</b> '.$resp_name.'<br>
                         <b>Target Date:</b> '.$last_inser_details->resp_target.' ';
                           }else{
                             $edpcomments='';
                           }
                         }


                           $last_insert_id='latest';
             $historyData=$this->ncmodule_model->getStatusHistory($row->uniq_slno,$last_insert_id);
                if(count($historyData)>0){
                              foreach($historyData as $histData);
                               //$hist_remarks=$histData->remarks;
                              $hist_remarks=$histData->remarks;
                }else{
                    $hist_remarks='';
                }



            $no++;
            $rowexcel++;
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray);
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray1);
            $prestasi->setCellValue('A'.$rowexcel, $no);
            $prestasi->setCellValue('B'.$rowexcel, $this->utilities->getDateFormat($row->date_of_nc,"-","-"));
            $prestasi->setCellValue('C'.$rowexcel, $row->nc_tag_slno);
            $prestasi->setCellValue('D'.$rowexcel, $row->nc_title);
            $prestasi->setCellValue('E'.$rowexcel, $this->employeedetails->getDeptName($row->nc_observed_at));
            $prestasi->setCellValue('F'.$rowexcel, $list_display);
            $prestasi->setCellValue('G'.$rowexcel, $this->utilities->getDateFormat($row->target_date,"-","-"));
            $prestasi->setCellValue('H'.$rowexcel, $row->project);
            $prestasi->setCellValue('I'.$rowexcel, $this->get_domain_name($row->domain_id));
            $prestasi->setCellValue('J'.$rowexcel, $this->get_category_name($row->category_id));
            $prestasi->setCellValue('K'.$rowexcel, $noofdays);
           //$prestasi->setCellValue('L'.$rowexcel, $sub_display);
            $prestasi->setCellValue('L'.$rowexcel, $this->get_status($row->status));
            $prestasi->setCellValue('M'.$rowexcel, $hist_remarks);
            $prestasi->setCellValue('N'.$rowexcel, $edpcomments);
            $prestasi->setCellValue('O'.$rowexcel, $trootcause);
            $prestasi->setCellValue('P'.$rowexcel, $row->nc_closing_stmt);
            $prestasi->setCellValue('Q'.$rowexcel, $this->utilities->getDateFormat($row->date_nc_closer,"-","-"));
             

        }

        $prestasi->setTitle('NC  Details');
       //print_r($phpExcel);

        //$prestasi->$this->sample();
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"NC_Report.xls\"");
        header("Cache-Control: max-age=0");
        $objWriter = PHPExcel_IOFactory::createWriter($phpExcel, "Excel5");
        $objWriter->save("php://output");

}
function NCStaticsReport(){
        set_time_limit(120);
        $this->load->library("PHPExcel");
        $phpExcel = new PHPExcel();
        $prestasi = $phpExcel->setActiveSheetIndex(0);
        //merger
        $phpExcel->getActiveSheet()->mergeCells('A1:I1');
        //manage row hight
        $phpExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);
        //style alignment
        $styleArray = array('alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                                                 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,),);
        $phpExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);  $phpExcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);

        //border
        $styleArray1 = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));

        //background
        $styleArray12 = array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => 'FFEC8B',),),);

        //freeepane
        $phpExcel->getActiveSheet()->freezePane('A3');
        //coloum width
        $phpExcel->getActiveSheet()->getColumnDimension('A')->setWidth(4.1);
        $phpExcel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
        $phpExcel->getActiveSheet()->getColumnDimension('K')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('N')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('P')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('R')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('S')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('T')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('U')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('V')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('W')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('X')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(4.5);

        $prestasi->setCellValue('A1', 'NC Log Report');
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray1);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray12);
        $prestasi->setCellValue('A2', 'Slno');
        $prestasi->setCellValue('B2', 'Date Of Nc');
        $prestasi->setCellValue('C2', 'NC No');
        $prestasi->setCellValue('D2', 'NC Title');
        //$prestasi->setCellValue('E2', 'Analysis Details');
        $prestasi->setCellValue('E2', 'Status');
        $prestasi->setCellValue('F2', 'Target Date');
        $prestasi->setCellValue('G2', 'Date Of NC Closer');
        $prestasi->setCellValue('H2', 'Root Cause ');
        $prestasi->setCellValue('I2', 'Action Taken ');
        $prestasi->setCellValue('J2', 'Ageing Of NC');
        $prestasi->setCellValue('K2', 'Responsibility');
        

        $no=0;
        $rowexcel = 2;
        $resp='';
        $trootcause="";
        $action_taken="";
        $list=$this->ncmodule_model->get_nc_reports();
        if($list!="")
        {
         foreach ($list as $ngeneration_list)
            {
                $responcebility=explode(",",$ngeneration_list->responcesibility);
            $resp='';
                  for($i=0;$i<count($responcebility);$i++)
                {
                    $resp.=$this->employeedetails->getName($responcebility[$i]);
                     $resp.=",";

                }

                $assign=explode(",",$ngeneration_list->assign);
                $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                    $curr=date("Y-m-d");
                    $date2=strtotime($curr);
                     $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays=floor($datediff/(60*60*24));

                 $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                 $noofdays=$kpidates;

                 $trootcause="Process Root Cause: ".$ngeneration_list->proc_root_cause."\n Escape Root Cause: ".$ngeneration_list->escape_root_cause;
                 $action_taken=$ngeneration_list->nc_closing_stmt;

                 $no++;
            $rowexcel++;
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray);
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray1);
            $prestasi->setCellValue('A'.$rowexcel, $no);
            $prestasi->setCellValue('B'.$rowexcel, $this->utilities->getDateFormat($ngeneration_list->date_of_nc,"-","-"));
            $prestasi->setCellValue('C'.$rowexcel, $ngeneration_list->nc_tag_slno);
            $prestasi->setCellValue('D'.$rowexcel, $ngeneration_list->nc_title);
           // $prestasi->setCellValue('E'.$rowexcel, $ngeneration_list->nc_details);
            $prestasi->setCellValue('E'.$rowexcel, $this->get_status($ngeneration_list->status));
            $prestasi->setCellValue('F'.$rowexcel, $this->utilities->getDateFormat($ngeneration_list->target_date,"-","-"));
            $prestasi->setCellValue('G'.$rowexcel, $ngeneration_list->date_nc_closer);
            $prestasi->setCellValue('H'.$rowexcel, $trootcause );
            $prestasi->setCellValue('I'.$rowexcel, $action_taken);
            $prestasi->setCellValue('J'.$rowexcel, $noofdays);
            $prestasi->setCellValue('K'.$rowexcel, $resp);
            $prestasi->setCellValue('L'.$rowexcel, '');

            }
        }

        $prestasi->setTitle('NC  Statics');
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"statics.xls\"");
        header("Cache-Control: max-age=0");
        $objWriter = PHPExcel_IOFactory::createWriter($phpExcel, "Excel5");
        $objWriter->save("php://output");
}

function MRExcell(){
        set_time_limit(120);
        $this->load->library("PHPExcel");
        $phpExcel = new PHPExcel();
        $prestasi = $phpExcel->setActiveSheetIndex(0);
        //merger
        $phpExcel->getActiveSheet()->mergeCells('A1:I1');
        //manage row hight
        $phpExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);
        //style alignment
        $styleArray = array('alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                                                 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,),);
        $phpExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);  $phpExcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);

        //border
        $styleArray1 = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));

        //background
        $styleArray12 = array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => 'FFEC8B',),),);

        //freeepane
        $phpExcel->getActiveSheet()->freezePane('A3');
        //coloum width
        $phpExcel->getActiveSheet()->getColumnDimension('A')->setWidth(4.1);
        $phpExcel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
        $phpExcel->getActiveSheet()->getColumnDimension('K')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('N')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('P')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('R')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('S')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('T')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('U')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('V')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('W')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('X')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(4.5);

        $prestasi->setCellValue('A1', 'NC Log Report');
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray1);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray12);
        $prestasi->setCellValue('A2', 'Slno');
        $prestasi->setCellValue('B2', 'Responsibility');
        $prestasi->setCellValue('C2', 'Department');
        $prestasi->setCellValue('D2', 'Opened during the period');
        $prestasi->setCellValue('E2', 'NC handled (Total NC)');
        $prestasi->setCellValue('F2', 'NC closed');
        $prestasi->setCellValue('G2', 'Average of closed NC(months)');
        $prestasi->setCellValue('H2', 'Still Open');
        $prestasi->setCellValue('I2', 'Average of Pending NC (months)');
        $prestasi->setCellValue('J2', 'Capability (%)');
        $prestasi->setCellValue('K2', 'Company Average NC Closer Time(Months)');
        $prestasi->setCellValue('L2', 'Performance (%)');
        $prestasi->setCellValue('M2', 'Leading or Lagging with company (%)');

 $no=0;
$rowexcel = 2;
$resp=$this->ncmodule_model->get_nc_reports_mr();
//print_r($resp);
//exit;
$responsible=array();
foreach($resp as $responce){
$responcebility=explode(",",$responce->responcesibility);
  for($i=0;$i<count($responcebility);$i++)
                {
                    $responsible[]=$responcebility[$i];

                }

}
$resp_persons=array_unique($responsible);

$j=0;

foreach($resp_persons as $sub_assign){
  $j++;
  $noofdays=array();
  $status='=9';
  $ncss=$this->ncmodule_model->get_noofnc_closed($sub_assign,$status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                     //$curr=date("Y-m-d");
                     $curr=$ngeneration_list->date_of_nc;
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
if(count($noofdays)!='0'){
$closeavg=array_sum($noofdays)/count($noofdays);
}else{
    $closeavg='';
}



$noofdays=array();
  $status='!=9';
  $ncss=$this->ncmodule_model->get_noofnc($sub_assign,$status);
  //print_r($ncss);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);

    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
//                    $curr=date("Y-m-d");
//                     $date2=strtotime($curr);

                     $curr=$this->utilities->getDateFormat($this->input->post('end_date'),"-","-");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}

if(count($noofdays)!='0'){
$not_completed_avg=array_sum($noofdays)/count($noofdays);
}else{
$not_completed_avg='';
}



$noofdays=array();
  $ncss=$this->ncmodule_model->get_comp_close();
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                    $curr=date("Y-m-d");
                    $date2=strtotime($curr);
                    $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));

                 $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                 $noofdays[]=$kpidates;

}

if(count($noofdays)!='0'){
$irres_per_avg=array_sum($noofdays)/count($noofdays);
}else{
    $irres_per_avg='';
}

 $prev=$this->ncmodule_model->get_count_prev_irstatus($sub_assign);
foreach($prev as $previous);


$status='';

    $list=$this->ncmodule_model->get_nc_reports_total($sub_assign,$status);
foreach($list as $data);
//print_r($data);

$status='=9';
$list2=$this->ncmodule_model->get_nc_close_total($sub_assign,$status);
foreach($list2 as $data2);



$status='!=9';
$list3=$this->ncmodule_model->get_nc_reports_total($sub_assign,$status);
foreach($list3 as $data3);



//$nohandle=$data->total+$previous->previous+$data2->total;
$nohandle=$data3->total+$previous->previous+$data2->total;

//$nohandle=$data->total;
$avg_of_nc_close=round(((intval($closeavg)*12)/365),2);
$avg_of_nc_not_close=round(((intval($not_completed_avg)*12)/365),2);
$companyavg=round((($irres_per_avg*12)/365),2);


@$capability=($data2->total*100)/$nohandle;

if($avg_of_nc_close!='0'){
$performance=($companyavg*100)/$avg_of_nc_close;
$performance=round($performance,2);
}else{
    $performance='';
}

if($performance!=''&&$performance!='100'){
@$leading=($performance-100)/$nohandle;
$leading=round($leading,2);
}
else{
    $leading='';
}

$stillopen=$nohandle-$data2->total;


if($data2->total==0){
    $avg_of_nc_close=0;
}





            $no++;
            $rowexcel++;
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray);
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray1);
            $prestasi->setCellValue('A'.$rowexcel, $no);
            $prestasi->setCellValue('B'.$rowexcel, $this->employeedetails->getName($sub_assign));
            $prestasi->setCellValue('C'.$rowexcel, $this->employeedetails->getDept($sub_assign));
            $prestasi->setCellValue('D'.$rowexcel, $data->total);
            $prestasi->setCellValue('E'.$rowexcel, $nohandle);
            $prestasi->setCellValue('F'.$rowexcel, $data2->total);
            $prestasi->setCellValue('G'.$rowexcel, $avg_of_nc_close);
            $prestasi->setCellValue('H'.$rowexcel, $stillopen);
            $prestasi->setCellValue('I'.$rowexcel, $avg_of_nc_not_close);
            $prestasi->setCellValue('J'.$rowexcel, $capability);
            $prestasi->setCellValue('K'.$rowexcel, $companyavg);
            $prestasi->setCellValue('L'.$rowexcel, $performance);
            $prestasi->setCellValue('M'.$rowexcel, $leading);
            $prestasi->setCellValue('N'.$rowexcel, '');

}


        $prestasi->setTitle('MR Reports');
       //print_r($phpExcel);

        //$prestasi->$this->sample();
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"NC_Report.xls\"");
        header("Cache-Control: max-age=0");
        $objWriter = PHPExcel_IOFactory::createWriter($phpExcel, "Excel5");
        $objWriter->save("php://output");
}



function KPIExcell(){
        set_time_limit(120);
        $this->load->library("PHPExcel");
        $phpExcel = new PHPExcel();
        $prestasi = $phpExcel->setActiveSheetIndex(0);
        //merger
        $phpExcel->getActiveSheet()->mergeCells('A1:I1');
        //manage row hight
        $phpExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);
        //style alignment
        $styleArray = array('alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                                                 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,),);
        $phpExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);  $phpExcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);

        //border
        $styleArray1 = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));

        //background
        $styleArray12 = array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => 'FFEC8B',),),);

        //freeepane
        $phpExcel->getActiveSheet()->freezePane('A3');
        //coloum width
        $phpExcel->getActiveSheet()->getColumnDimension('A')->setWidth(4.1);
        $phpExcel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
        $phpExcel->getActiveSheet()->getColumnDimension('K')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('N')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('P')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('R')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('S')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('T')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('U')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('V')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('W')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('X')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(4.5);

        $prestasi->setCellValue('A1', 'NC Log Report');
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray1);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray12);
        $prestasi->setCellValue('A2', 'Slno');
        $prestasi->setCellValue('B2', ' From Date');
        $prestasi->setCellValue('C2', 'To Date');
        $prestasi->setCellValue('D2', 'No.of nc opened');
        $prestasi->setCellValue('E2', 'NC handled (Total NC)');
        $prestasi->setCellValue('F2', 'NC closed');
        $prestasi->setCellValue('G2', 'Capability%');
        $prestasi->setCellValue('H2', 'Still Open');
        $prestasi->setCellValue('I2', 'Average in this period closed');
        $prestasi->setCellValue('J2', 'Average in this period pending');


         $no=0;
$rowexcel = 2;
  $noofdays=array();
           $status='=9';
  $ncss=$this->ncmodule_model->get_all_kpi_nc_closed($status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$ngeneration_list->date_nc_closer;
                }else{
                     $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));
                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
if(count($noofdays)!='0'){
$irres_per_avg=array_sum($noofdays)/count($noofdays);
}else{
    $irres_per_avg='';
}


       $noofdays=array();
           $status='!=9';
           $future=" or (`status`=9 and `date_nc_closer` > '".$this->utilities->getDateFormat($this->input->post('end_date'),"-","-")."') ";

           $futur_less=" and `status`!=9 and `date_of_nc` < '".$this->utilities->getDateFormat($this->input->post('end_date'),"-","-")."' ";

           $status=$status.$futur_less.$future;
           $ncss=$this->ncmodule_model->get_all_kpi_nc($status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($this->utilities->getDateFormat($this->input->post('end_date'),"-","-"));
                $enddate=$this->input->post('end_date');
                }else{
                    //$curr=date("Y-m-d");
                    $curr=$this->utilities->getDateFormat($this->input->post('end_date'),"-","-");
                    $date2=strtotime($curr);
                    $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
if(count($noofdays)!='0'){
$pending=array_sum($noofdays)/count($noofdays);
}else{
    $pending='';
}

    $status='';
    $list=$this->ncmodule_model->get_KPI_All($status);
   // print_r($list);
foreach($list as $data);
$total=$data->total;

    $list4=$this->ncmodule_model->get_KPI_All_previous();
foreach($list4 as $data4);
$previous=$data4->previous;


 $list5=$this->ncmodule_model->get_KPI_All_previous_greater();
foreach($list5 as $data5);
$future=$data5->future;

$status='=9';
$list2=$this->ncmodule_model->get_KPI_All_COMP($status);
foreach($list2 as $data2);
$completed=$data2->total;

$status='!=9';
$list3=$this->ncmodule_model->get_KPI_All($status);
foreach($list3 as $data3);



$list4=$this->ncmodule_model->get_KPI_All_Open();
foreach($list4 as $data4);

//echo $data4->total;
$no_of_nc_handled=$data4->total+$completed+$future;
//$no_of_nc_handled=$total+$previous+$future+$completed;
//$no_of_nc_handled=$no_of_nc_handled-$total;
//echo $total."-".$previous."-".$future;
$notcompleted=$no_of_nc_handled-$completed;

@$capability=round(($completed*100)/$no_of_nc_handled,2);

$average=round(($irres_per_avg*12)/365,2);

$average_pending=round(($pending*12)/365,2);

            $no++;
            $rowexcel++;
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray);
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray1);
            $prestasi->setCellValue('A'.$rowexcel, $no);
            $prestasi->setCellValue('B'.$rowexcel, $this->input->post('start_date'));
            $prestasi->setCellValue('C'.$rowexcel, $this->input->post('end_date'));
            $prestasi->setCellValue('D'.$rowexcel, $total);
            $prestasi->setCellValue('E'.$rowexcel, $no_of_nc_handled);
            $prestasi->setCellValue('F'.$rowexcel, $completed);
            $prestasi->setCellValue('G'.$rowexcel, @$capability);
            $prestasi->setCellValue('H'.$rowexcel, $notcompleted);
            $prestasi->setCellValue('I'.$rowexcel, $average);
            $prestasi->setCellValue('J'.$rowexcel, $average_pending);


        $prestasi->setTitle('KPI Reports');
       //print_r($phpExcel);

        //$prestasi->$this->sample();
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"KPI.xls\"");
        header("Cache-Control: max-age=0");
        $objWriter = PHPExcel_IOFactory::createWriter($phpExcel, "Excel5");
        $objWriter->save("php://output");
}


function OPENNCS(){

        set_time_limit(120);
        $this->load->library("PHPExcel");
        $phpExcel = new PHPExcel();
        $prestasi = $phpExcel->setActiveSheetIndex(0);
        //merger
        $phpExcel->getActiveSheet()->mergeCells('A1:I1');
        //manage row hight
        $phpExcel->getActiveSheet()->getRowDimension(1)->setRowHeight(25);
        //style alignment
        $styleArray = array('alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
                                                 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER,),);
        $phpExcel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);  $phpExcel->getActiveSheet()->getStyle('A1:I1')->applyFromArray($styleArray);

        //border
        $styleArray1 = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));

        //background
        $styleArray12 = array('fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID,'startcolor' => array('rgb' => 'FFEC8B',),),);

        //freeepane
        $phpExcel->getActiveSheet()->freezePane('A3');
        //coloum width
        $phpExcel->getActiveSheet()->getColumnDimension('A')->setWidth(4.1);
        $phpExcel->getActiveSheet()->getColumnDimension('B')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('C')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('D')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('G')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('H')->setWidth(15);
        $phpExcel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('J')->setWidth(30);
        $phpExcel->getActiveSheet()->getColumnDimension('K')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('L')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('M')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('N')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('O')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('P')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Q')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('R')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('S')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('T')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('U')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('V')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('W')->setWidth(20);
        $phpExcel->getActiveSheet()->getColumnDimension('X')->setWidth(10);
        $phpExcel->getActiveSheet()->getColumnDimension('Y')->setWidth(4.5);
        $phpExcel->getActiveSheet()->getColumnDimension('Z')->setWidth(4.5);

        $prestasi->setCellValue('A1', 'NC Log Report');
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray1);
        $phpExcel->getActiveSheet()->getStyle('A2:AL2')->applyFromArray($styleArray12);
        $prestasi->setCellValue('A2', 'Slno');
        $prestasi->setCellValue('B2', 'Responsibility');
        $prestasi->setCellValue('C2', 'Name');
        $prestasi->setCellValue('D2', 'No of NCs');
        $prestasi->setCellValue('E2', 'List of NCs');
        $prestasi->setCellValue('F2', 'Avg time of working NCs(in months)');
        


         $no=0;
$rowexcel = 2;
  $noofdays=array();

$resp=$this->ncmodule_model->get_nc_reports_openncs();
$responsible=array();
foreach($resp as $responce){
$responsible[]=$responce->responcesibility;
}

$resp_persons=array_unique($responsible);

$j=0;
foreach($resp_persons as $sub_assign){

    $j++;


  //echo $sub_assign."<br>";
  $noofdays=array();
  $status='=9';
  $ncss=$this->ncmodule_model->get_noofnc($sub_assign,$status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
               if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                $enddate=$this->input->post('end_date');
                }else{
                     $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

//               $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));
                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
if(count($noofdays)!='0'){
$closeavg=array_sum($noofdays)/count($noofdays);
}else{
    $closeavg='';
}


$noofdays=array();
  $status='!=9';
  $ncss=$this->ncmodule_model->get_noofnc_open($sub_assign,$status);
//print_r($ncss);
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($this->utilities->getDateFormat($this->input->post('end_date'),"-","-"));
                $enddate=$this->input->post('end_date');
                }else{
                     $curr=$this->utilities->getDateFormat($this->input->post('end_date'),"-","-");
                     $date2=strtotime($curr);
                     $enddate=$curr;
                }

//                $datediff=$date2-$date1;
//                $noofdays[]=floor($datediff/(60*60*24));

                $kpidates=$this->associatemodel->kpidates($ngeneration_list->date_of_nc,$enddate);
                $noofdays[]=$kpidates;

}
//print_r($noofdays);
if(count($noofdays)!='0'){
$not_completed_avg=array_sum($noofdays)/count($noofdays);
}else{
    $not_completed_avg='';
}
$noofdays=array();
  $ncss=$this->ncmodule_model->get_comp_close();
foreach($ncss as $ncno){
$data=$this->ncmodule_model->get_selected_generation_list($ncno->uniq_slno);
    foreach($data as $ngeneration_list);

     $date1=strtotime($ngeneration_list->date_of_nc);
                if($ngeneration_list->date_nc_closer!='0000-00-00'){
                $date2=strtotime($ngeneration_list->date_nc_closer);
                }else{
                    $curr=date("Y-m-d");
                     $date2=strtotime($curr);
                }

                $datediff=$date2-$date1;
                $noofdays[]=floor($datediff/(60*60*24));

}

if(count($noofdays)!='0'){
$irres_per_avg=array_sum($noofdays)/count($noofdays);
}else{
    $irres_per_avg='';
}

 $prev=$this->ncmodule_model->get_count_prev($sub_assign);
foreach($prev as $previous);


$status='';
    $list=$this->ncmodule_model->get_nc_reports_total($sub_assign,$status);
foreach($list as $data);
$status='=9';
$list2=$this->ncmodule_model->get_nc_reports_total($sub_assign,$status);
foreach($list2 as $data2);
$status='!=9';
$list3=$this->ncmodule_model->get_nc_reports_total_openc($sub_assign,$status);
//print_r($list3);

$totalopen=array();
$tag_slno='';
foreach($list3 as $data3){
    $totalopen[]=$data3->nc_tag_slno;
    $tag_slno.=$data3->nc_tag_slno.",";
}
$count_open=count($totalopen);

//echo $previous->previous;
$nohandle=$data->total+$previous->previous;
//$nohandle=$data->total;
$avg_of_nc_close=round((($closeavg*12)/365),2);
$avg_of_nc_not_close=round((($not_completed_avg*12)/365),2);
$companyavg=round((($irres_per_avg*12)/365),2);

@$capability=($data2->total*100)/$data->total;

if($avg_of_nc_close!='0'){
$performance=($companyavg*100)/$avg_of_nc_close;
}else{
    $performance='';
}

if($performance!=''&&$performance!='100'&& $data->total!='0'){
$leading=($performance-100)/$data->total;
}
else{
    $leading='';
}

$sub_display='';

$responcebility=explode(",",$sub_assign);
  for($i=0;$i<count($responcebility);$i++)
                {
                    $sub_display.=$this->employeedetails->getName($responcebility[$i])."";
                                  if($i<(count($responcebility)-1)){
                                    $sub_display.="\n";
                                    }
                }


 $final_avg=round(($not_completed_avg*12)/365,2);

$dataopenc="(".$tag_slno.")";


            $no++;
            $rowexcel++;
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray);
            $phpExcel->getActiveSheet()->getStyle('A'.$rowexcel.':AL'.$rowexcel)->applyFromArray($styleArray1);
            $prestasi->setCellValue('A'.$rowexcel, $no);
            $prestasi->setCellValue('B'.$rowexcel, $sub_assign);
            $prestasi->setCellValue('C'.$rowexcel, $sub_display);
            $prestasi->setCellValue('D'.$rowexcel, $count_open);
            $prestasi->setCellValue('E'.$rowexcel, $dataopenc);
            $prestasi->setCellValue('F'.$rowexcel, $final_avg);
            
           
}


        $prestasi->setTitle('Open NCs Reports');
       //print_r($phpExcel);

        //$prestasi->$this->sample();
        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=\"openncs.xls\"");
        header("Cache-Control: max-age=0");
        $objWriter = PHPExcel_IOFactory::createWriter($phpExcel, "Excel5");
        $objWriter->save("php://output");
}


 function get_status($status)
    {

        $status=$this->utilities->getConditionData(array('table'=>'nc_status_master',
                'field'=>'status_name','required_field'=>'status_name'
   ,'condition'=>' and `status`="'.$status.'" '));
  return $status;
    }

      function get_project($proj_slno)
    {
        $pro_name=$this->utilities->getConditionData(array('table'=>'projects',
                'field'=>'project','required_field'=>'project'
   ,'condition'=>' and `project_no`="'.$proj_slno.'" '));
  return $pro_name;
    }
    
    function toassoc_prev($assoc_prev=array(),$nc_gen_no,$responcesibility,$dfmea,$pfmea)
    {
        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
        // $to_explo=@explode(",",$assoc_prev);
        $to_data='';$to_slectasso='';
        foreach($assoc_prev as $to_val) {
          $to_slectasso.=$to_val."_";
          $to_data.= $this->employeedetails->getMailId($to_val).',';           
        }
       
        $to=substr($to_data,0,-1);
        
        $respns=explode(',',$responcesibility);
        $cc_data='';
        for($h=0;$h<count($respns);$h++){
          $cc_data.=$this->employeedetails->getMailId($respns[$h]).",";  
        }
        $cc=substr($cc_data,0,-1).','.$this->employeedetails->getMailId('900522').','.$this->employeedetails->getMailId('903808');
        $bcc='';
        if($dfmea=='on' && $pfmea=='on'){
          $updt_stnd='DFMEA/PFMEA';
        }else if($dfmea=='on'){
          $updt_stnd='DFMEA';
        }
        else if($pfmea=='on'){
          $updt_stnd='PFMEA';
        }else{
          $updt_stnd='';
        }
        $click='<br><a href="'.base_url().'index.php/ncmodule/nc_updtstandards/'.urlencode(base64_encode($this->input->post('uniq_slno'))).'/'.$to_slectasso.'/session">8D Report</a>';

        $subject="Requesting to update ".$updt_stnd." against NC number - ".$nc_gen_no;
        $body="<html><body>
                <i>Dear Associate(s),</i><br /></br>
                Please check if any information to be updated in ".$updt_stnd." against NC- ".$nc_gen_no."</br>";
        $body.=$click."<br><br>";
        $body.="<br>Regards,<br><em>".$this->employeedetails->getName($this->session->userdata('user_id'))."</em>
                </body></html>";
        $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
        if($updt_stnd!=''){
          $this->utilities->sendingmail($mailArray);
        }
        
    }


function tohodmail($array){
    $respname='';
    $respcode='';
    $assignname='';
    $asigncode='';
    $responcebility=explode(",",$array['responcesibility']);
    for($i=0;$i<count($responcebility);$i++)
                {
                 $respname.=$this->employeedetails->getName($responcebility[$i]);
                  $respname.="<br>";
                }
for($i=0;$i<count($responcebility);$i++)
                {
    $respcode.=$responcebility[$i];
    $respcode.="<br>";
                // $to.=$this->employeedetails->getMailId($responcebility[$i]);
                }
$assign=explode(",",$array['assign']);
 for($i=0;$i<count($assign);$i++)
                {
                 $assignname.=$this->employeedetails->getName($assign[$i]);
                  $assignname.="<br>";
                }
for($i=0;$i<count($assign);$i++)
                {
    $asigncode.=$assign[$i];
    $asigncode.="<br>";
                // $to.=$this->employeedetails->getMailId($assign[$i]);
                }

  $hod_empcode_md5=$this->utilities->getConditionData(array('table'=>'user_master',
                'field'=>'empcode_md5','required_field'=>'empcode_md5'
   ,'condition'=>' and `empcode`="900522" '));

$click='<br><a href="'.base_url().'index.php/ncmodule/hod_edit/'.urlencode(base64_encode($array['uniq_slno'])).'/'.$this->input->post('end_user').'/session">Click</a>';

        $body='';
        $body.='<html><body bgcolor="#FAFAD2" >';
        $body.='<i>Dear Associate</i><br />';
  $body.='Please find the details of NC & kindly  approve to close.
 <br /></br>';
  $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>NC TAG</th>
<th>Title</th>
<th>NC Closing Statement</th>
<th>Responsibility</th>
<th>Status</th>
</tr>
<td>'.$array['nctagno'].'</td><td style="text-align:justify;">'.$array['title'].'</td><td style="text-align:justify;">'.$array['ncclosingstmt'].'</td><td>'.$respname.'</td><td>'.$this->get_status($array['status']).'</td>

</thead>';


    $body.='</table><br>';
    $body.='Please'.$click.'   here to Approve / Comment';

    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


  
    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808');
        $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970');
        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
            $to=$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId($this->input->post('end_user'));
            //$cc=$this->employeedetails->getMailId('903808');
            $cc=$this->employeedetails->getMailId('900038').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970');
            $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970');
        }

  $subject='Request To Close - NC Number-'.$array['nctagno'];



    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);


        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}

function tohodmail_resp($array){
    $respname='';
    $respcode='';
    $assignname='';
    $asigncode='';
    $subassmail='';
    $repsmail='';
    $responcebility=explode(",",$array['responcesibility']);
    for($i=0;$i<count($responcebility);$i++)
                {
                 $respname.=$this->employeedetails->getName($responcebility[$i]);
                  $respname.="<br>";
                }
for($i=0;$i<count($responcebility);$i++)
                {
    $respcode.=$responcebility[$i];
    $respcode.="<br>";
                 $repsmail.=$this->employeedetails->getMailId($responcebility[$i]);
                 $repsmail.=",";
                }
$assign=explode(",",$array['assign']);
 for($i=0;$i<count($assign);$i++)
                {
                 $assignname.=$this->employeedetails->getName($assign[$i]);
                  $assignname.="<br>";
                }
for($i=0;$i<count($assign);$i++)
                {
    $asigncode.=$assign[$i];
    $asigncode.="<br>";
                 $subassmail.=$this->employeedetails->getMailId($assign[$i]);
                 $subassmail.=",";
                }

  $hod_empcode_md5=$this->utilities->getConditionData(array('table'=>'user_master',
                'field'=>'empcode_md5','required_field'=>'empcode_md5'
   ,'condition'=>' and `empcode`="900522" '));

//$click='<br><a href="'.base_url().'index.php/ncmodule/hod_edit/'.$array['uniq_slno'].'">Click</a>';

        $body='';
        $body.='<html><body bgcolor="#FAFAD2" >';
        $body.='<i>Dear Sir</i><br />';
  $body.='Please find the details of NC
 <br /></br>';
  $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>NC TAG</th>
<th>Title</th>
<th>NC Closing Statement</th>
<th>Responsibility</th>
<th>Status</th>
</tr>
<td>'.$array['nctagno'].'</td><td style="text-align:justify;">'.$array['title'].'</td><td style="text-align:justify;">'.$array['ncclosingstmt'].'</td><td>'.$respname.'</td><td>'.$this->get_status($array['status']).'</td>

</thead>';


    $body.='</table><br>';
    //$body.='Please'.$click.'here to Approval/Comment';

    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id'));
        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
            $to=$repsmail;
            $cc=$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
            $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$subassmail.",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');


        }

  $subject='Request To Close - NC Number-'.$array['nctagno'];



    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);


        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}

function requestmail($array){

    $responcebility=explode(",",$array['responcesibility']);

    $respname='';
    $respcode='';
    $resp_mail='';
    for($i=0;$i<(count($responcebility));$i++)
                {
                 $respname.=$this->employeedetails->getName($responcebility[$i]);
                  $respname.="<br>";
                }
for($i=0;$i<count($responcebility);$i++)
                {
    $respcode.=$responcebility[$i];
    $respcode.="<br>";

    $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
    if($i<(count($responcebility)-1)){
         $resp_mail.=",";
                                    }
                // $to.=$this->employeedetails->getMailId($responcebility[$i]);
                }


      if($array['rework_no']==''){
          $reworkno="NA";
      }else{
          $reworkno=$array['rework_no'];
      }


     $body='';
        $body.='<html><body bgcolor="#FAFAD2" >';
        $body.='<i>Dear Associate</i><br /></br>';
  $body.='Please find the Details of NC to be Opened. <br /></br>';
    $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>Date Of NC</th>
<th>NC Details</th>
<th>Area Of NC</th>
<th>Target Date</th>
<th>Responsibility</th>
<th>Reference number</th>
</tr>
<td>'.$this->utilities->getDateFormat($array['date_of_nc'],"-","-").'</td><td style="text-align:justify;">'.$array['nc_details'].'</td><td>'.$this->employeedetails->getDeptName($array['area_of_nc']).'</td><td>'.$this->utilities->getDateFormat($array['target_date'],"-","-").'</td><td>'.$respname.'</td><td>'.$reworkno.'</td>
</thead>';
    $body.='</table><br>';
    $click='<br><a href="'.base_url().'index.php/ncmodule/nc_request_list/session">Click</a>';
    $body.="Please $click here to Register NC";
    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc='';
        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
             if($resp_mail=="0"){
                $resp_mail='';
            }
            $to=$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
            
            //$cc=$resp_mail;
            $cc='';
            $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        }

   $subject='NC OPEN: Request -'.$array['uniq_slno'];

    //$bcc=$this->employeedetails->getMailId('903808');


    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);


        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}

function ncgenerationmail($array){

    $respname='';
    $respcode='';
    $assignname='';
    $asigncode='';
    $resp_mail='';
    $assign_mail='';
    $responcebility=explode(",",$array['responcesibility']);
    for($i=0;$i<count($responcebility);$i++)
                {
                 $respname.=$this->employeedetails->getName($responcebility[$i]);
                  $respname.="<br>";
                }
for($i=0;$i<count($responcebility);$i++)
                {
    $respcode.=$responcebility[$i];
    $respcode.="<br>";

    $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
    if($i<(count($responcebility)-1)){
         $resp_mail.=",";
                                    }
                // $to.=$this->employeedetails->getMailId($responcebility[$i]);
                }
$assign=explode(",",$array['assign']);
 for($i=0;$i<count($assign);$i++)
                {
                 $assignname.=$this->employeedetails->getName($assign[$i]);
                  $assignname.="<br>";
                }
for($i=0;$i<count($assign);$i++)
                {
    $asigncode.=$assign[$i];
    $asigncode.="<br>";

     $assign_mail.=$this->employeedetails->getMailId($assign[$i]);
    if($i<(count($assign)-1)){
         $assign_mail.=",";
                                    }

                // $to.=$this->employeedetails->getMailId($assign[$i]);
                }

        $body='';
        $body.='<html><body bgcolor="#FAFAD2" >';
        $body.='<i>Dear Associate</i><br />';
  $body.='Please find the Details of NC  <br /></br>';
    $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>Date Of NC Open</th>
<th>NC Number</th>
<th>NC Title</th>
<th>Area Of NC</th>
<th>Target Date</th>
<th width="20%">Responsibility</th>
<!--<th width="20%">Sub Assignee</th>-->
</tr>
<td>'.$this->utilities->getDateFormat($array['date_of_nc'],"-","-").'</td><td>'.$array['nc_tag_slno'].'</td><td style="text-align:justify;">'.$array['nc_title'].'</td><td>'.$this->employeedetails->getDeptName($array['nc_observed_at']).'</td><td>'.$this->utilities->getDateFormat($array['target_date'],"-","-").'</td><td>'.$respname.'</td><!--<td>'.$assignname.'</td>-->

</thead>';


    $body.='</table><br>';

    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc='';

        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
            $to=$resp_mail;
            if($assign_mail=="0"){
                $assign_mail='';
            }
           // $cc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('900038').",".$assign_mail.",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
            $cc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('900522').",".$assign_mail.",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
            //$bcc=$assign_mail.",".$this->employeedetails->getMailId('900522');
            $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
            }

    $subject='NC Number-'.$array['nc_tag_slno'];



    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);


        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}



function hodrespondmail($array){
    $responcebility=explode(",",$array['responcesibility']);
    $assign=explode(",",$array['assign']);
$resp='';
$resp_mail='';
    for($i=0;$i<count($responcebility);$i++)
                {
                 $resp.=$this->employeedetails->getName($responcebility[$i]);
                  $resp.="<br>";

                   $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
                                if($i<(count($responcebility)-1)){
                                     $resp_mail.=",";
                                                                }
                }

        $body='';
        $body.='<html><body bgcolor="#FAFAD2" >';
        $body.='<i>Dear Associate,</i><br />';
  $body.=' <br /></br>';
    $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>NC TAG No</th>
<th>Title</th>
<th>Responsibility</th>
<th>NC Closing Statement</th>
<th>NC HOD Status</th>
<th>NC HOD Remarks</th>
<th>Review Time</th>
</tr>
<td>'.$array['nctagno'].'</td><td style="text-align:justify;">'.$array['title'].'</td><td>'.$resp.'</td><td style="text-align:justify;">'.$array['ncclosingstmt'].'</td><td>'.$this->get_hod_status_name($array['hod_status']).'</td><td style="text-align:justify;">'.$array['hod_remarks'].'</td><td>'.$array['review_time'].'</td>
</thead>';


    $body.='</table><br>';

    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId('903808');
        $bcc='';
        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
               $to=$resp_mail;
               $cc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
               $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        }

   $subject='Request To Close-NC Number-'.$array['nctagno'];

    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);


        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}
function hodtoedp($array){
    $responcebility=explode(",",$array['responcesibility']);
    $assign=explode(",",$array['assign']);
$resp='';
$resp_mail='';
    for($i=0;$i<count($responcebility);$i++)
                {
                 $resp.=$this->employeedetails->getName($responcebility[$i]);
                  $resp.="<br>";
                  $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
                                if($i<(count($responcebility)-1)){
                                     $resp_mail.=",";
                                                                }

                }
$click='<br><a href="'.base_url().'index.php/ncmodule/edp_edit/'.urlencode(base64_encode($array['uniq_slno'])).'/session">Click</a>';

        $body='';
        $body.='<html><body bgcolor="#FAFAD2" >';
        $body.='<i>Dear Sir,</i><br />';
  $body.='Please find the details of NC & kindly  approve to close';
    $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>NC TAG No</th>
<th>Title</th>
<th>Responsibility</th>
<th>NC Closing Statement</th>
<th>NC HOD Remarks</th>
<th>NC HOD Status</th>
</tr>
<td>'.$array['nctagno'].'</td><td style="text-align:justify;">'.$array['title'].'</td><td>'.$resp.'</td><td style="text-align:justify;">'.$array['ncclosingstmt'].'</td><td style="text-align:justify;">'.$array['hod_remarks'].'</td><td>'.$this->get_hod_status_name($array['hod_status']).'</td>

</thead>';


    $body.='</table><br>';
    $body.='Please'.$click.'   here to Approve / Comment';
    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc='';
        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
            $to=$this->employeedetails->getMailId('900038');
            $cc=$resp_mail;
            $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        }
   $subject='Request To Close-NC Number-'.$array['nctagno'];
    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);


        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}
function edprespondmail($array){
    $responcebility=explode(",",$array['responcesibility']);
    $assign=explode(",",$array['assign']);

    $resp='';
    $resp_mail='';
    for($i=0;$i<count($responcebility);$i++)
                {
                 $resp.=$this->employeedetails->getName($responcebility[$i]);
                 $resp.="<br>";
                   $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
                                if($i<(count($responcebility)-1)){
                                     $resp_mail.=",";
                                                                }
                }

     $subresp='';
    $subresp_mail='';
    for($i=0;$i<count($assign);$i++)
                {
                 $subresp.=$this->employeedetails->getName($assign[$i]);
                 $subresp.="<br>";
                   $subresp_mail.=$this->employeedetails->getMailId($assign[$i]);
                                if($i<(count($assign)-1)){
                                     $subresp_mail.=",";
                                                                }
                }


                 if($array['edp_status']=='2'){
                  $color="#FFE4E1";
                }else{
                  $color="#00FA9A";
                }


        $body='';
        $body.='<html><body bgcolor="'.$color.'" >';
        $body.='<i>Dear Associate,</i><br />';
  $body.=' <br />';
    $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>NC TAG No</th>
<th>Title</th>
<th>Responsibility</th>
<th>NC Closing Statement</th>
<th>ED-P Sir Status</th>
<th>ED-P Sir Remarks</th>';

    if($array['edp_status']=='2'){
$body.='<th>Review Time</th>';
    }
$body.='</tr><td>'.$array['nctagno'].'</td><td style="text-align:justify;">'.$array['title'].'</td><td>'.$resp.'</td><td style="text-align:justify;">'.$array['ncclosingstmt'].'</td><td>'.$this->get_hod_status_name($array['edp_status']).'</td><td style="text-align:justify;">'.$array['edp_remarks'].'</td>';

if($array['edp_status']=='2'){
$body.='<td>'.$array['edp_call_date'].'</td>';
}

$body.='</thead>';


    $body.='</table><br>';

    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc='';
        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
             $to=$resp_mail;
             $cc=$subresp_mail.",".$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
             $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
        }




    $subject='Request To Close-NC Number-'.$array['nctagno'];



    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);

        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}

function remindermail(){
    //echo "haiii";
    $list=$this->ncmodule_model->get_nc_generation_list();

   $responbility=array();
    foreach($list as $sublist){

         $responbility[]=$sublist->responcesibility;
    }
$respindi=array_unique($responbility);
   // print_r($respindi);
//exit;
foreach($respindi as $resp){
    $body='';
    $body.='<html><body bgcolor="#00FA9A" >';
    $body.='<i>Dear Associate,</i><br /></br>';
   // $body.='Please update NC Status<br />';
    $click='<a href="'.base_url().'index.php/ncmodule/nc_generation_list/session">Click</a>';
    $body.='<br>Please '.$click.' here to update NC Status';
    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';

    $to_mail="";
    $rep_per=explode(",",$resp);
        $i=0;
        foreach($rep_per as $rep_mail){
            $to_mail.=$this->employeedetails->getMailId($rep_mail);
            if($i<(count($rep_per)-1)){
               $to_mail.=",";
            }
            $i++;
        }

 
    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc='';
        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
             $to=$to_mail;
             $cc=$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
             $bcc='';
        }




    $subject='Update NC Status';



    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);


//print_r($mailArray);

      $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}
   redirect('ncmodule/nc_generation_list');
}



function edp_resp_mail($array){
    //echo "haiii";


    $list=$this->ncmodule_model->get_selected_generation_list($array['uniq_slno']);

   foreach($list as $sublist);

   $respindi=explode(',',$sublist->responcesibility);
   $responcebility=array_unique($respindi);


    $resp_mail='';
    for($i=0;$i<count($responcebility);$i++)
                {
                   $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
                                if($i<(count($responcebility)-1)){
                                     $resp_mail.=",";
                                                                }
                }

      $mail_persons=array_values(array_filter($this->input->post('resp')));
      $mail_persons=array_values(array_unique($mail_persons));

     // print_r($mail_persons);
        $person_mail='';
    for($i=0;$i<count($mail_persons);$i++)
                {
                   $person_mail.=$this->employeedetails->getMailId($mail_persons[$i]);
                                if($i<(count($mail_persons)-1)){
                                     $person_mail.=",";
                                                                }

                  
                }




    $assign=explode(",",$sublist->assign);

     $subresp='';
    $subresp_mail='';
    for($i=0;$i<count($assign);$i++)
                {
                 $subresp.=$this->employeedetails->getName($assign[$i]);
                 $subresp.="<br>";
                   $subresp_mail.=$this->employeedetails->getMailId($assign[$i]);
                                if($i<(count($assign)-1)){
                                     $subresp_mail.=",";
                                                                }
                }

                //echo $person_mail;
//exit;

    $body='';
    $body.='<html><body  >';
    $body.='<i>Dear Associate,</i><br />';
    $click='<a href="'.base_url().'index.php/ncmodule/nc_resp_entry/session/'.@$array['status_id'].'">Click</a>';
    $body.='Please check and inform the action plan or status details.';

      $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
                <thead>
                <tr>
                <th>NC Tag</th>
                <th>Title</th>
                <th>Review Comment / Remarks</th>
                <th>Target Date</th>
                </tr></thead>
                <tr>
                <td>'.$array['nc_gen_no'].'</td><td style="text-align:justify;">'.$sublist->nc_title.'</td>
                    <td>'.$array['mr_comm'].'</td><td>'.$array['resp_target'].'</td>
                </tr></table>';

    $body.='<br>Please '.$click.' here to update NC Status';
    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName('900038').'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId('900038');

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$person_mail;
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc='';

//                 if($array['resp_mail']!=''){
//                    $to=$this->employeedetails->getMailId($array['resp_mail']);
//                    $cc=$resp_mail;
//                    $bcc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
//                   }
//
//                   if($array['resp_mail']==''){
//                    $to=$resp_mail;
//                    $cc=$this->employeedetails->getMailId('903808');
//                   $bcc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
//                   }


        }else{
                     if(count($mail_persons)>0){
                        $to=$person_mail;
                        $cc=$resp_mail.",".$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('900038').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
                        $bcc=$subresp_mail.",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
                       }

                       if(count($mail_persons)==0){
                        $to=$resp_mail;
                        $cc=$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('900038').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
                       $bcc=$subresp_mail.",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('900038').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
                       }
        }



    $subject='Update NC Status-'.$array['nc_gen_no'];

//
//         $to=$this->employeedetails->getMailId('903916');
//         $cc=$this->employeedetails->getMailId('903916');
//         $bcc=$this->employeedetails->getMailId('903916');

    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);
    //print_r($mailArray);
        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);

}


function respmail_resp($slno){
    $list=$this->ncmodule_model->get_status_history($slno);
    foreach($list as $sublist);
    $nclist=$this->ncmodule_model->get_selected_generation_list($sublist->nc_tag_slno);
    foreach($nclist as $ncsublist);

      $respindi=explode(',',$ncsublist->responcesibility);
   $responcebility=array_unique($respindi);


    $resp_mail='';
    for($i=0;$i<count($responcebility);$i++)
                {
                   $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
                                if($i<(count($responcebility)-1)){
                                     $resp_mail.=",";
                                                                }
                }


                 $assignval=explode(',',$ncsublist->assign);
   $assign=array_unique($assignval);

   $asigncode="";
   $assign_mail="";

                for($i=0;$i<count($assign);$i++)
                {
    $asigncode.=$assign[$i];
    $asigncode.="<br>";

     $assign_mail.=$this->employeedetails->getMailId($assign[$i]);

    // echo $assign[$i];


    if($i<(count($assign)-1)){
         $assign_mail.=",";
                    }
                }

    $body='';
    $body.='<html><body  >';
    $body.='<i>Dear Sir,</i><br />';
      $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
                <thead>
                <tr>
                <th>NC Tag</th>
                <th>Title</th>
                <th>ED-P Sir Comment</th>
                <th>Target Date</th>
                 <th>Status / Action Plan</th>
                </tr></thead>
                <tr>
                <td>'.$ncsublist->nc_tag_slno.'</td><td style="text-align:justify;">'.$ncsublist->nc_title.'</td>
                <td style="text-align:justify;">'.$sublist->edp_comments.'</td><td>'.$sublist->resp_target.'</td><td style="text-align:justify;">'.$this->input->post('resp_remarks').'</td>
                </tr></table>';

    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc='';
        }else{
        $to=$this->employeedetails->getMailId('900038');
        $cc=$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('903808').",".$resp_mail.",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970').",".$assign_mail;
        $bcc=$this->employeedetails->getMailId($this->session->userdata('user_id'));
        }



    $subject='Updated NC Status-'.$ncsublist->nc_tag_slno;



    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);

        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);

}


function getFilename($array=array())
    {
        //print_r($array);
         $filename=$this->utilities->getConditionData(array('table'=>'nc_attachments',
                'field'=>'file_name','required_field'=>'file_name'
   ,'condition'=>' and `uniq_slno`="'.$array['uniq_slno'].'" and `type`="'.$array['type'].'" and `delete1`=0'));


//if(date('Y-m-d')=='2020-09-02'){
      $link=  " <a href='".base_url()."index.php/ncmodule/downloadfile/".$array['type']."/$filename'>$filename</a>";
//}else{
//$link=  "";
//}
      if($filename!='')
      {
          $link=$link;
      }
      else
      {
          $link="N/A";
      }


      return $link;

    }
    function downloadfile()
    {
        $type=$this->uri->segment(3);
        $filename=$this->uri->segment(4);
        $this->load->helper('download');
//        if(date('Y-m-d')=='2020-09-02'){
        $path=file_get_contents(getcwd().'/application/views/attachments/ncattachments/'.$type.'/'.$filename);
        force_download($filename, $path);
//        }else{
//            
//        }
    }

function getMultipleFilename($array=array())
    {

           $link='';
           $data=$this->ncmodule_model->getfiles($array['uniq_slno'],$array['type']);

        //print_r($data);
        if(count($data)>0){
        $i=0;
        foreach($data as $filename ){
        $i++;
        $filename=$filename->file_name;
//        if(date('Y-m-d')=='2020-09-02'){
          $link.=  " <a href='".base_url()."index.php/ncmodule/downloadfile/".$array['type']."/$filename'>$filename</a>&nbsp;&nbsp;&nbsp;
                     <a style='color:red' href='".base_url()."index.php/ncmodule/deletefile/".$array['type']."/".$filename."/".$array['uniq_slno']." '>Delete</a><br>";
//        }else{
//        $link.=  "";
//        }
           }
        }else{
           $link="N/A";
        }
       return $link;

    }

    function getUpdateMultipleFilename($array=array())
    {

           $link='';
           $data=$this->ncmodule_model->get_file_update($array['uniq_slno']);
        //print_r($data);
       // exit;
        if(count($data)>0){
        $i=0;
        foreach($data as $filename ){
        $i++;

          //$filename=$filename->update_atta;
           $slno=$filename->slno;
           $tag=$filename->nc_tag_slno;
            if(!empty($filename)){
//                if(date('Y-m-d')=='2020-09-02'){
          $link.=" <a href='".base_url()."index.php/ncmodule/update_attdownload/".urlencode(base64_encode($slno))."/$tag'>$filename->update_atta</a>
                     <a style='color:red' href='".base_url()."index.php/ncmodule/deletefileupdate/".urlencode(base64_encode($slno))."/".$filename->update_atta."/".$tag." '>Delete</a><br>";
//          }else{
//                $link.="";
//          }
             }
           }
        }else{
           $link="N/A";
        }
       return $link;

    }


    function get_hod_status_name($status){
        if($status=='1'){
            return "Approved";
        }else{
            return "Call For review";
        }
    }



    function history_edit(){
        echo $this->uri->segment(3);
    }

    function testlatest(){
          $qry="SELECT max(slno) as slno FROM `nc_status_history` WHERE `nc_tag_slno`='632'  ";
           $query= $this->db->query($qry);
          $data= $query->result_array();

          foreach($data as $slno);
           print_r($slno['slno']);
    }

function deletefile(){
  
     $type=$this->uri->segment(3);
     $filename=$this->uri->segment(4);
     $uniq_slno=$this->uri->segment(5);


    $data=$this->ncmodule_model->deleteFile($uniq_slno,$type,$filename);
//    $path=getcwd().'/application/views/attachments/ncattachments/'.$type.'/'.$filename;
//    unlink($path);
     redirect('ncmodule/nc_generation_edit/'.urlencode(base64_encode($uniq_slno)).'');
}

function deletefileupdate(){

     $slno=base64_decode(urldecode($this->uri->segment(3)));
     //$filename=$this->uri->segment(4);
     //$uniq_slno=$this->uri->segment(5);
     $result=$this->ncmodule_model->get_status_history($slno);
     foreach($result as $data);
     $filename=$data->update_atta;
     $uniq_slno=$data->nc_tag_slno;

    $data=$this->ncmodule_model->deleteFileUpdate($uniq_slno,$slno,$filename);
    $path=getcwd().'/application/views/attachments/ncattachments/update_attachments/'.$filename;
    unlink($path);
     redirect('ncmodule/nc_generation_edit/'.urlencode(base64_encode($uniq_slno)).'');
}

function reminder_nc_mail(){


     $appr_pend_list=$this->ncmodule_model->get_reminder_data();
    // print_r($appr_pend_list);


     foreach($appr_pend_list as $pend)
     {
   
      $hod_app_call_date="";
        $array=array('hod_status'=>$pend->hod_status,'hod_remarks'=>$pend->hod_remarks,'nctagno'=>$pend->nc_tag_slno,'title'=>$pend->nc_title,
            'ncclosingstmt'=>$pend->nc_closing_stmt,'responcesibility'=>$pend->responcesibility,'assign'=>$pend->assign,'review_time'=>$hod_app_call_date,
         'uniq_slno'=>$this->input->post('nc_gen_no'));
                    $this->tohodmail_app_pend($array);
     }


}
function tohodmail_app_pend($array){


     $responcebility=explode(",",$array['responcesibility']);
    $assign=explode(",",$array['assign']);
$resp='';
$resp_mail='';
    for($i=0;$i<count($responcebility);$i++)
                {
                 $resp.=$this->employeedetails->getName($responcebility[$i]);
                  $resp.="<br>";
                  $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
                                if($i<(count($responcebility)-1)){
                                     $resp_mail.=",";
                                                                }

                }
$click='<br><a href="'.base_url().'index.php/ncmodule/edp_edit/'.urlencode(base64_encode($array['uniq_slno'])).'/session">Click</a>';

        $body='';
        $body.='<html><body bgcolor="#FAFAD2" >';
        $body.='<i>Dear Sir,</i><br />';
  $body.='Please find the details of NC & kindly  approve to close';
    $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>NC TAG No</th>
<th>Title</th>
<th>Responsibility</th>
<th>NC Closing Statement</th>
<th>NC HOD Remarks</th>
<th>NC HOD Status</th>
</tr>
<td>'.$array['nctagno'].'</td><td style="text-align:justify;">'.$array['title'].'</td><td>'.$resp.'</td><td style="text-align:justify;">'.$array['ncclosingstmt'].'</td><td style="text-align:justify;">'.$array['hod_remarks'].'</td><td>'.$this->get_hod_status_name($array['hod_status']).'</td>

</thead>';


    $body.='</table><br>';
    $body.='Please'.$click.'   here to Approve / Comment';
    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970');
        $cc=$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808');
        $bcc='';
        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
//            $to=$this->employeedetails->getMailId('900038');
//            $cc=$resp_mail;
//            $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id'));

           $to=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
           $cc="";
           $bcc="";
        }
   $subject='Request To Close-NC Number-'.$array['nctagno'];
    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);
     print_r($mailArray);

       // $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);

}

function ncgenerationRepoenmail($array){

    $respname='';
    $respcode='';
    $assignname='';
    $asigncode='';
    $resp_mail='';
    $assign_mail='';
    $responcebility=explode(",",$array['responcesibility']);
    for($i=0;$i<count($responcebility);$i++)
                {
                 $respname.=$this->employeedetails->getName($responcebility[$i]);
                  $respname.="<br>";
                }
for($i=0;$i<count($responcebility);$i++)
                {
    $respcode.=$responcebility[$i];
    $respcode.="<br>";

    $resp_mail.=$this->employeedetails->getMailId($responcebility[$i]);
    if($i<(count($responcebility)-1)){
         $resp_mail.=",";
                                    }
                // $to.=$this->employeedetails->getMailId($responcebility[$i]);
                }
$assign=explode(",",$array['assign']);
 for($i=0;$i<count($assign);$i++)
                {
                 $assignname.=$this->employeedetails->getName($assign[$i]);
                  $assignname.="<br>";
                }
for($i=0;$i<count($assign);$i++)
                {
    $asigncode.=$assign[$i];
    $asigncode.="<br>";

     $assign_mail.=$this->employeedetails->getMailId($assign[$i]);
    if($i<(count($assign)-1)){
         $assign_mail.=",";
                                    }

                // $to.=$this->employeedetails->getMailId($assign[$i]);
                }

        $body='';
        $body.='<html><body bgcolor="#FAFAD2" >';
        $body.='<i>Dear Associate</i><br />';
  $body.='Please find the Details of NC --Reopend <br /></br>';
    $body.='<table class="bordered" border="1" cellspacing="0" width="100%">
<thead>
<tr>
<th>Date Of NC Open</th>
<th>NC Number</th>
<th>NC Title</th>
<th>Reason For Reopen</th>
<th>Area Of NC</th>
<th>Target Date</th>
<th width="20%">Responsibility</th>
<!--<th width="20%">Sub Assignee</th>-->
</tr>
<td>'.$this->utilities->getDateFormat($array['date_of_nc'],"-","-").'</td>
            <td>'.$array['nc_tag_slno'].'</td><td style="text-align:justify;">'.$array['nc_title'].'</td>
           <td style="text-align:justify;">'.$array['reopen_reson'].'</td>
           <td>'.$this->employeedetails->getDeptName($array['nc_observed_at']).'</td><td>'.$this->utilities->getDateFormat($array['target_date'],"-","-").'</td><td>'.$respname.'</td><!--<td>'.$assignname.'</td>-->

</thead>';


    $body.='</table><br>';

    $body.='<br><br>Regards,<br>';
    $body.='<em>'.$this->employeedetails->getName($this->session->userdata('user_id')).'</em>';
    $body.='</body></html>';


    $from=$this->employeedetails->getMailId($this->session->userdata('user_id'));

   // $to=$this->employeedetails->getMailId($mgrmgr);
    if(base_url()=="http://192.168.0.27/rewamp/"){
        $to=$resp_mail;
        //$cc=$this->employeedetails->getMailId('903808');
         $cc=$this->employeedetails->getMailId('903808').$assign_mail;
         $bcc='';

        }else{
    //$to=$this->employeedetails->getMailId($array['reporting']);
            $to=$resp_mail;
            if($assign_mail=="0"){
                $assign_mail='';
            }
            $cc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('900038').",".$assign_mail.",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
            //$bcc=$assign_mail.",".$this->employeedetails->getMailId('900522');
            $bcc=$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId($this->session->userdata('user_id')).",".$this->employeedetails->getMailId('902970').",".$this->employeedetails->getMailId('902970');
            }

    $subject='NC Number-'.$array['nc_tag_slno'];



    $mailArray=array('from'=>$from,
                    'to'=>$to,
                    'cc'=>$cc,
                    'bcc'=>$bcc,
                    'subject'=>$subject,
                    'body'=>$body);


        $this->utilities->sendingmail($mailArray);

        unset($to,$cc,$bcc,$subject,$body);
}


function meetingupdate(){

    $data['title']="Meeting Update";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

        $titleData['title']="NC Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";

         $uniqslno=$this->uri->segment(3);
         $nav_tools['edit']=$this->uri->segment(4);
        

          $list=$this->ncmodule_model->getmeetingselectedlist($uniqslno);
          //print_r($list);
          
          $editlist="";
          $nav_tools['desc']="";
          $i=0;
          foreach($list as $result){
                
             //  print_r($result);
                if($result->type=="1"){
                 $nav_tools['desc']=$result->desc;
                    }
                    if($result->type=="2"){
                   
                    $link=  " <a  href='".base_url()."index.php/ncmodule/meetdownloadfile/".urlencode(base64_encode($result->slno))." ' >$result->desc</a>";
//$link=  "";
                   $editlist.="<tr>
                                 <td>Attachment:</td>
                                 <td>$link</td>
                              </tr>";
                            }
                            $i++;
                            
                }
          
          $editlist.="<tr><td><input type='hidden' name='uniq_slno' name='uniq_slno' value='$uniqslno'></td></tr>";
          

          if($this->uri->segment(4)=="edit"){
             $nav_tools['editlist']=$editlist;
          }           


         

//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if(count($employeedetails)>0||$employeedetails!=""){
//        foreach($employeedetails as $employeedetails);
//
//    }

        //if(@$employeedetails->rolename!=""){
            if($this->session->userdata("user_id")=='900522' || $this->session->userdata("user_id")=='900038' || $this->session->userdata("user_id")=='903808'  || $this->session->userdata("user_id")=='902273' || $this->session->userdata("user_id")=='902970' || $this->session->userdata("user_id")=='903808'){
            $this->load->view('nc_module_meeting',$nav_tools);

            $this->load->view('footer');
        }else{

            $this->load->view('error');
      //  $this->load->view('error');
            $this->load->view('footer');
  }
}
  public function meetinsert(){
    //   echo "haiiii";

         //print_r($_FILES);
         //exit;
         //echo $this->input->post('uniq_slno');
//exit;
$uniq_slno=$this->utilities->getColMax(array('table_name'=>'nc_module_meeting', 'column_name'=>'uniq_slno','default_condition'=>'delete1=0', 'condition'=>'','debug'=>false));
 $insert_ntry=array('uniq_slno'=>$uniq_slno,'desc'=>$this->input->post('desc'),'type'=>"1",'created_by'=>$this->session->userdata("user_id"),'created_date'=>date('Y-m-d'));
 $ntry_data=$this->utilities->insert(array('table'=>'nc_module_meeting','ntry_data'=>$insert_ntry));


            $path=getcwd().'/application/views/attachments/ncattachments/meeting_attachment';
       
    $this->load->library('upload');
    $this->upload->initialize(array(
        "upload_path"=>$path,
        "allowed_types"=>"*"
    ));

    if(@$_FILES['file_name']['name'][0]!=''){

    if($this->upload->do_multi_upload("file_name")){
        $multi_files_data=$this->upload->get_multi_upload_data();
    }


    //print_r($multi_files_data);

    foreach($multi_files_data as $file_data){
  
         if($file_data['file_name']!=''){
                         $attachdata=array('uniq_slno'=>$uniq_slno,'desc'=>$file_data['file_name'],'type'=>"2",'created_by'=>$this->session->userdata("user_id"),'created_date'=>date('Y-m-d'));
                $this->utilities->insert(array('table'=>'nc_module_meeting','ntry_data'=>$attachdata));

         }
    }
 //print_r($attachdata);
    }

 redirect('ncmodule/meetingupdate'); 
    
  }

  public function meetinglist(){
             $data['title']="Meeting Update";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

        $titleData['title']="NC Module";
        $this->load->view('title',$titleData);
        $nav_tools['navigation_tabs']="";


          $list=$this->ncmodule_model->getmeetinglist();
      
          $i=1;
          $listdata="";
       foreach($list as $data){

        $link="<a href='".base_url()."index.php/ncmodule/meetingupdate/$data->uniq_slno/edit'>Edit</a>";
                    
                $listdata.="<tr>
                       <td>".$data->uniq_slno."<br>
                       $link</td>
                       <td>".$data->desc."</td>
                       <td>".$this->employeedetails->getName($data->created_by)."</td>
                       <td>".$data->created_date."</td>
                    
                     </tr>";
                     $i++;
            }

            $nav_tools['listdata']=$listdata;

//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if(count($employeedetails)>0||$employeedetails!=""){
//        foreach($employeedetails as $employeedetails);
//
//        }

        //if(@$employeedetails->rolename!=""){
            if($this->session->userdata("user_id")=='900522' || $this->session->userdata("user_id")=='900038' || $this->session->userdata("user_id")=='903808'  || $this->session->userdata("user_id")=='902273' || $this->session->userdata("user_id")=='902970' || $this->session->userdata("user_id")=='903808'){
            $this->load->view('nc_module_meetinglist',$nav_tools);

            $this->load->view('footer');
        }else{

            $this->load->view('error');
      //  $this->load->view('error');
            $this->load->view('footer');
  }
  }




  function meetdownloadfile()
    {
   
         $slno=base64_decode(urldecode($this->uri->segment(3)));

        $this->load->helper('download');

             $result = $this->ncmodule_model->getmeetlno($slno);
                           foreach($result as $data);

        $filename=$data->desc;

    
        $path=file_get_contents(getcwd().'/application/views/attachments/ncattachments/meeting_attachment/'.$filename);
        force_download($filename, $path);
    }


    function meetupdate(){
          // print_r($_POST);
         //print_r($_FILES);
//          //echo $this->input->post('uniq_slno');
    //     exit;

          $uniq_slno=$this->input->post('uniq_slno');
           $uniq_slnoarray=array('uniq_slno'=>$uniq_slno,'type'=>1);
           $update_data=array('desc'=>$this->input->post('desc'));

           $ntry_data=$this->utilities->update(array('table'=>'nc_module_meeting','update_data'=>$update_data,'update_condition'=>$uniq_slnoarray));        

   $path=getcwd().'/application/views/attachments/ncattachments/meeting_attachment';
    $this->load->library('upload');
    $this->upload->initialize(array(
        "upload_path"=>$path,
        "allowed_types"=>"*"
    ));


    if(@$_FILES['file_name']['name'][0]!=''){
    if($this->upload->do_multi_upload("file_name")){
        $multi_files_data=$this->upload->get_multi_upload_data();
    }

    foreach($multi_files_data as $file_data){
  
  //print_r($file_data);

         if($file_data['file_name']!=''){
                         $attachdata=array('uniq_slno'=>$uniq_slno,'desc'=>$file_data['file_name'],'type'=>"2",'created_by'=>$this->session->userdata("user_id"),'created_date'=>date('Y-m-d'));
                $this->utilities->insert(array('table'=>'nc_module_meeting','ntry_data'=>$attachdata));

         }
       }
 //print_r($attachdata);
      }


      redirect('ncmodule/meetinglist'); 
    }
    function nc_updtstandards(){
        $data['title']="NC Module";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $data['empdept']=$this->employeedetails->getDept($data['empcode']);
        $this->load->view('header',$data);

          $titleData['session_activate']=$this->utilities->getSession();
        $titleData['session_activate_sts']=1;
        $this->load->view('title',$titleData);

        $nav_tools['navigation_tabs']="";
            $uniq_slno=base64_decode(urldecode($this->uri->segment(3)));
            $list=$this->ncmodule_model->get_selected_generation_list($uniq_slno);
            foreach($list as $list_total);

          $nav_tools['list']=$list_total;
          
          $sublist=$this->ncmodule_model->getAppHis($uniq_slno);
             $history="";
                   $deletbutton='<img id="tr_parent_add_button" class="tr_parent_add_button" title="Add" alt="Add" src="'.base_url().'/public/images/onebit_33.png" style="cursor:pointer;" height="15" width="15"  >';
                $history.="<div id='hist_view' style='display:none; z-index:1000;background-color:#B0C4DE;position:absolute;left:50px; '>
                            <table border='1' cellspaing='0' style='font-size:14px;' width='100%'>
                                <tr>
                                <th>Emp Code</th>
                                <th>Emp Name</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Remarks<span style='float:right;color:red' onclick='closeHistoryView()'><b>".$deletbutton."</b></span></th>
                                </tr>";
                $statusname="";
                foreach($sublist as $subdata){
                    
                    $statusname=$this->utilities->getConditionData(array('table'=>'nc_status_master',
                                            'field'=>'status_name','required_field'=>'status_name'
                                            ,'condition'=>' and `status`="'.$subdata->status.'" '));
               $history.="<tr>
                                 <td>".$subdata->empcode."</td>
                                 <td>".$this->employeedetails->getName($subdata->empcode)."</td>
                                 <td>".$this->utilities->getDateFormat($subdata->date,"-","-")." </td>
                                 <td>".$statusname."</td>
                                 <td>".$subdata->remarks."</td>
                         </tr>";
                             }
                $history.="</table></div>";
                
         $nav_tools['histry'] ="<span id='history_view' style='cursor:pointer;' onclick='getHistoryView()'><a href='#'>Histry</a></span>".$history."";

//        $employeedetails=$this->session->userdata('employeedetails');
//
//
//      if($this->session->userdata("user_id")!=''){
//      if(count($employeedetails)>0||$employeedetails!=""){
//                        foreach($employeedetails as $employeedetails);
//           }
//                    }
//                       else{
//                         $employeedetails='';
//                       }

         $uri_associ=$this->uri->segment(4);
         $expld_assci=explode('_',$uri_associ);
        foreach($expld_assci as $to_val) {
          if($to_val==$this->session->userdata("user_id")){
            $this->load->view('nc_updtstandards',$nav_tools);
            $this->load->view('footer');
          }
        }
}

function masterDetailsData()
    {
        $empcode=$this->uri->segment(3);
        $empres=$this->ncmodule_model->getArrayTable('user_master',' and `empcode`="'.$empcode.'"');
          if(empty($empres)){
            echo "error";
        }else{ 
            foreach($empres as $getFields);
            $empname=$getFields->empname;
            echo $empname;
        }
       
    }
  function ncperformancecheck_mail(){    //   testing      ncperformancecheck_test      ncperformancecheck_mail
      $result = $this->ncmodule_model->getArraytable("nc_generation"," and `futuredt_check` and `date_future_trg`='".date('Y-m-d')."'");
      $from='NC';
      $empcode='';
      $cc=$this->employeedetails->getMailId('900522').",".$this->employeedetails->getMailId('903808').",".$this->employeedetails->getMailId('902970');
      //$cc='';
      $bcc="amanig@medha.com"; 
      
      foreach ($result as $value) {
        $respns=explode(',',$value->responcesibility);
        $to_data='';
        $to_slectasso='';
        for($h=0;$h<count($respns);$h++){
          $to_slectasso=$respns[$h]."_";
          $to_data.=$this->employeedetails->getMailId($respns[$h]).",";  
        }
        $to_slectasso=$to_slectasso."_900522_903808_902970";
        $to=substr($to_data,0,-1);
        $subject='Review the performance of the improvement action or CA/PA taken against NC-'.$value->nc_tag_slno;
        $click='<br><a href="'.base_url().'index.php/ncmodule/nc_updtstandards/'.urlencode(base64_encode($value->uniq_slno)).'/'.$to_slectasso.'/session">8D Report</a>';
        $body='<html><body style="">';
        $body.='Dear Associate(s),<br><br>Please check/review the performance of the improvement action or CA/PA taken against NC-'.$value->nc_tag_slno.'<br><br>';
        $body.=$click."<br><br>";
        $body.='Regards,<br><em>NCA Team,</em><br>';
        $body.='</body></html>';
          $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
          //print_r($mailArray);
          $this->utilities->sendingmail($mailArray);
      }
        
      
     
  }  
  function get_dept(){

    $loc_id=$this->input->post("loc_id");
    $deptname='';
      $deptdata = $this->ncmodule_model->getAllRecords('dept_master',array('loc'=>$loc_id), $order=array('field'=>"deptname", 'type'=>ASC));
      $deptname.='<option value="">--SELECT--</option>';
      foreach($deptdata as $dept_val){
      $deptname.='<option value="'.$dept_val->deptcode.'">'.$dept_val->deptname.'</option>';
        }
        echo $deptname;
  
}   

}
?>