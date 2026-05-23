<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of kanban_mat
 *
 * @author bg903916
 */
class drawing_tot extends CI_Controller
{
    //put your code here
    function __construct() 
    {
        parent::__construct();
        $this->load->model('employeedetails',"",true);
        $this->load->model('');
        //$this->load->model('servicereportmodel');
        $this->load->helper(array('form'));
        $this->load->library('session');
        $this->load->library('navigationmenu');
        $this->load->library('javascript');
        $this->load->library('pagination');
        $this->load->library('table');
        $this->load->library('utilities');        
        $this->load->library('dbtables');
        $this->load->library('upload');
        $this->load->library('image_lib');
        $this->load->helper('file');
        $this->load->helper('download');
        $this->load->helper('url');
       $this->load->model('inbox/drawing_tot_model',"",true);
       $this->load->model('inbox/header_model');
    }
    function bomverify(){
        
        $data['title']="BOM";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="BOM Verification";
        $this->load->view('title',$titleData);   
           
        //$getAdminList=$this->drawing_tot_model->getalldata('0',$this->session->userdata("user_id")); //to get all records under HEAD  from db
        //$nav_tools['tr']="";$i=1;
        //end of foreach loop
        // print_r($getAdminList);exit;
        $nav_tools['hod']=$this->utilities->selectionBox(
                array('select_name'=>'hod',
                    'select_id'=>'hod',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.`delete1`="0" ',
                    'condition'=>'and (user_master.`ass_role`="HEAD" OR user_master.`ass_role`="DR") and (user_master.`loc`="MSDC" OR user_master.`loc`="MSRO" )',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>''));
        
        
        $getAdminList=$this->drawing_tot_model->getalldata('0',$this->session->userdata("user_id")); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
           
        
           
       foreach($getAdminList as $list)
        
        {
            
            $nav_tools['tr'].="<tr>
                
                <td>$i<br/><a  href='".base_url()."/index.php/drawing_tot/bom_meview/".$list->drawing_bom_id."/'>View</a></td>
                <td><input type='hidden' id='drawing_bom_id' name='drawing_bom_id[]' value=".$list->drawing_bom_id." />"
    ."<a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".@$list->drawing_bom_id."/1'>".$list->drawing_bom_id."</a></td>
                <td>".$this->drawing_tot_model->getprojectname($list->drawing_bom_project)."</td>    
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_creater)."</td>        
                <td>".$this->employeedetails->getDept($list->drawing_bom_creater)."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_date))."</td>
                <td>".$this->drawing_tot_model->getcompletioStatusValue($list->drawing_bom_percentage)."</td>
                <td>Iteration  -  ".$list->iteration."</td>    
               </tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_inputs_verification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bomucpverify(){
        
        $data['title']="BOM";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="BOM Verification";
        $this->load->view('title',$titleData);   
           
        //$getAdminList=$this->drawing_tot_model->getalldata('0',$this->session->userdata("user_id")); //to get all records under HEAD  from db
        //$nav_tools['tr']="";$i=1;
        //end of foreach loop
        // print_r($getAdminList);exit;
        $nav_tools['hod']=$this->utilities->selectionBox(
                array('select_name'=>'hod',
                    'select_id'=>'hod',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.`delete1`="0" ',
                    'condition'=>'and (user_master.`ass_role`="HEAD" OR user_master.`ass_role`="DR") and (user_master.`loc`="MSDC" OR user_master.`loc`="MSRO" )',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>''));
        
        
        $getAdminList=$this->drawing_tot_model->getbomrevert('383',$this->session->userdata("user_id")); //to get all records under HEAD  from db
           $nav_tools['tr']="";$i=1;
           
        
           
       foreach($getAdminList as $list)
        
        {
            
            $nav_tools['tr'].="<tr>
                
                <td>$i<br/><a  href='".base_url()."/index.php/drawing_tot/bom_edit/".$list->drawing_bom_id."/'>View</a></td>
                <td><input type='hidden' id='drawing_bom_id' name='drawing_bom_id[]' value=".$list->drawing_bom_id." />"
               . "<a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".@$list->drawing_bom_id."/1'>".$list->drawing_bom_id."</a></td>
                <td>".$this->drawing_tot_model->getprojectname($list->drawing_bom_project)."</td>    
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_creater)."</td>        
                <td>".$this->employeedetails->getDept($list->drawing_bom_creater)."</td>
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_date))."</td>
                 <td>".$this->drawing_tot_model->getcompletioStatusValue($list->drawing_bom_percentage)."</td>
                 <td>Iteration  -  ".$list->iteration."</td>     
               </tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_inputs_verification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bommainverify(){
        
        $data['title']="BOM";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="BOM Verification";
        $this->load->view('title',$titleData);   
           
        $getAdminList=$this->drawing_tot_model->getbomdata('1',$this->session->userdata("user_id"),'drawing_bom_verifier','339'); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        //end of foreach loop
        // print_r($getAdminList);exit;
        $nav_tools['hod']=$this->utilities->selectionBox(
                array('select_name'=>'hod',
                    'select_id'=>'hod',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.`delete1`="0" ',
                    'condition'=>'and (user_master.`ass_role`="HEAD" OR user_master.`ass_role`="DR") and (user_master.`loc`="MSDC" OR user_master.`loc`="MSRO" )',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>''));
        
        foreach($getAdminList as $list)
        {
            $newpdf="NA";
            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);
            $dtdis="NA";
            if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    @$dtdis="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".@$list->drawing_bom_ecr."</a>";
                }else{
                  $dtdis="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                }
            }
            $ass_drw="NA";
            if(!empty($list->assm_drawing)){
                $ass_drw=$list->assm_drawing;
            }
            
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);//<td>".$hislist->bom_comment."</td>
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor2".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='2'  title='Approve' onClick='getReasonBox(".$i.",2)'' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor6".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='5'  title='Revert' onClick='getReasonBox(".$i.",5)' name='approve".$i."'>
                    </span>&nbsp;    
                <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea>
                    <br><span hidden id='showdocument".$i."'><input type='file' size='6' id='drawing_bom_finalpdf".$i."' name='drawing_bom_finalpdf".$i."' /> </td>
                
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_items."/".$this->drawing_tot_model->categoryname($list->type)."'>BOM</a></td>
                <td>".$newpdf."</td>        
                <td>".$list->drawing_bom_rev."</td>        
                <td>".@$ass_drw."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".@$dtdis."</td>    
                <td>".@$hislist->bom_comment."</td></tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_bom_vverification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bommainverify1(){
        
        $data['title']="BOM";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="BOM Verification";
        $this->load->view('title',$titleData);   
           
        $getAdminList=$this->drawing_tot_model->getbomdata('2',$this->session->userdata("user_id"),'drawing_bom_verifier1','339'); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        //end of foreach loop
        //print_r($getAdminList);
        $nav_tools['hod']=$this->utilities->selectionBox(
                array('select_name'=>'hod',
                    'select_id'=>'hod',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.`delete1`="0" ',
                    'condition'=>'and (user_master.`ass_role`="HEAD" OR user_master.`ass_role`="DR") and (user_master.`loc`="MSDC" OR user_master.`loc`="MSRO" )',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>'',
                    'required'=>true));
        
        foreach($getAdminList as $list)
        {
            $newpdf="NA";
            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);
            $dtdis="NA";
            if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    $dtdis="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".$list->drawing_bom_ecr."</a>";
                }else{
                  $dtdis="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                }
            }
            $ver1=$this->employeedetails->getName($list->drawing_bom_verifier);
            if(empty($list->drawing_bom_verifier)){
                $ver1="NA";
            }
            $ass_drw="NA";
            if(!empty($list->assm_drawing)){
                $ass_drw=$list->assm_drawing;
            }
            
            
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);//<td>".$hislist->bom_comment."</td>
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor3".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='3'  title='Approve' onClick='getReasonBox(".$i.",3)'' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor6".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='5'  title='Revert' onClick='getReasonBox(".$i.",5)' name='approve".$i."'>
                    </span>&nbsp; 
                <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea>
                    <br><span hidden id='showdocument".$i."'><input type='file' size='6' id='drawing_bom_finalpdf".$i."' name='drawing_bom_finalpdf".$i."' /></td>
               
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_items."/".$this->drawing_tot_model->categoryname($list->type)."'>BOM</a></td>
                <td>".$newpdf."</td>        
                <td>".$list->drawing_bom_rev."</td>        
                <td>".@$ass_drw."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".@$ver1."</td>        
                <td>".@$dtdis."</td>    
                <td>".@$hislist->bom_comment."</td></tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_bom_vverification1',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bom_vedit(){
        
        $drawing_bom_fid=$this->input->post('drawing_bom_fid');
        //$bom_status=$this->input->post('bom_status');
        //print_r($this->input->post('drawing_bom_fid'));
        for($d=0;$d<count($drawing_bom_fid);$d++){ 
            
        $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
        $bom_items ="drawing_bom_finalpdf".($d+1);
        
        if(@$_FILES['drawing_bom_finalpdf'.($d+1)]['name']!=''){
                    $config['upload_path'] = $bompath;       
                    $config['allowed_types'] = '*';
                    $config['encrypt_name'] = TRUE;
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $this->upload->do_upload($bom_items);
                    $file_data_two=$this->upload->data();
                    $finallink=$file_data_two['file_name'];
                    $file=$file_data_two['file_name'];
                    
        }
        else{
                $file="";
        }
            
            
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){ 
        $approver=$this->drawing_tot_model->getbomfields($drawing_bom_fid[$d]);
        foreach($approver as $approver_list);
        $status_var="verify";
        if(empty($approver_list->drawing_bom_verifier1) && $bom_status =='2'){
        $bom_status="3";  $status_var="approve";  $verify_hod=$approver_list->drawing_bom_approval;
        }
        else{
            $verify_hod=$approver_list->drawing_bom_verifier1;
        }
        $update_main=array('drawing_bom_status'=>$bom_status
            //,'drawing_bom_approval'=>$this->input->post('hod')
                ,'drawing_bom_finalpdf'=>$file);
        //print_r($update_main);
        $this->drawing_tot_model->updatebomfinal($update_main,$drawing_bom_fid[$d]);
        
        $bom_comment=$this->input->post('bom_comment'.($d+1));
        if(empty($bom_comment)){ $bom_comment="BOM Verified"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_fid[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
        
        
        
        
        
        
                        if($bom_status=='2' || $bom_status=='3'){ 
                        
                        if($approver_list->drawing_bom_rev == '999'){$rev = "Obsolete";}
                        else{$rev = $approver_list->drawing_bom_rev;}    
                            
                        $ecmno='-';if(!empty($approver_list->drawing_bom_ecr)){ $ecmno=$approver_list->drawing_bom_ecr; } 
                        
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($verify_hod);
                        $cc=$from.','.$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc='';
                        $subject='';
                        $subject='BOM Details - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Sir/Madam,</i><br /></br>';
                        $body.='Please '.$status_var.' the below BOM Details.';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                    <td align="center"><b>Project </b></td>
                                    <td align="center"><b>Material Code</b></td>
                                    <td align="center"><b>Material Description</b></td>
                                    <td align="center"><b>ECR No</b></td><td align="center"><b>R No</b></td>
                                    <td align="center"><b>Verified By</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectname($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td>
                                        <td align="center">'.@$ecmno.'</td><td align="center">'.@$rev.'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier).'</td></tr></table>';
                
                $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
                /*if(!empty($approver_list->drawing_bom_items)){
                $pdf=$bompath."/".$approver_list->drawing_bom_items;
                $newname="BOM - ".$approver_list->drawing_bom_main_code.".".substr($approver_list->drawing_bom_items,-3);
                $f2=getcwd()."/application/views/attachments/DRAWING/TEMP_BOM/".$newname;
                copy($pdf,$f2);
                }else{ $pdf='';}*/
                        
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->drawing_tot_model->sendingnewmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                //if(!empty($f2)){ unlink($f2); }
                        }else{
                        
                        //$this->drawing_tot_model->updatemulti('1',$approver_list->drawing_bom_id);   
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject='BOM '.$this->drawing_tot_model->getStatusValue($bom_status).' - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        //$subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Your BOM document is <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Material Code</b></td>
                                    <td align="center"><b>Material Description</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectname($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td></tr></table>';
                      
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }
                
                
                }
        }
        //exit();
        
        redirect('inbox/drawing_tot/bommainverify');
    }
    function bom_vedit1(){
        
        $drawing_bom_fid=$this->input->post('drawing_bom_fid');
        //$bom_status=$this->input->post('bom_status');
        //print_r($this->input->post('drawing_bom_fid'));
        for($d=0;$d<count($drawing_bom_fid);$d++){ 
            
        $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
        $bom_items ="drawing_bom_finalpdf".($d+1);
        
        if(@$_FILES['drawing_bom_finalpdf'.($d+1)]['name']!=''){
                    $config['upload_path'] = $bompath;       
                    $config['allowed_types'] = '*';
                    $config['encrypt_name'] = TRUE;
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $this->upload->do_upload($bom_items);
                    $file_data_two=$this->upload->data();
                    $finallink=$file_data_two['file_name'];
                    $file=$file_data_two['file_name'];
                    
        }
        else{
                $file="";
        }
            
            
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){ 
        $approver=$this->drawing_tot_model->getbomfields($drawing_bom_fid[$d]);
        foreach($approver as $approver_list);
        
        $update_main=array('drawing_bom_status'=>$bom_status
                ,'drawing_bom_finalpdf'=>$file);
        //$update_main=array('drawing_bom_status'=>$bom_status,'drawing_bom_approval'=>$this->input->post('hod'));
        //print_r($update_main);
        $this->drawing_tot_model->updatebomfinal($update_main,$drawing_bom_fid[$d]);
        
        $bom_comment=$this->input->post('bom_comment'.($d+1));
        if(empty($bom_comment)){ $bom_comment="BOM Verified"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_fid[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
        
        
        
        
        
        
                        if($bom_status=='3'){
                        
                        $ecmno='-';if(!empty($approver_list->drawing_bom_ecr)){ $ecmno=$approver_list->drawing_bom_ecr; }
                        
                        if($approver_list->drawing_bom_rev == '999'){$rev = "Obsolete";}
                        else{$rev = $approver_list->drawing_bom_rev;}
                        
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_approval);
                        $cc=$from.','.$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc='';
                        $subject='';
                        $subject='BOM Details - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Sir/Madam,</i><br /></br>';
                        $body.='Please approve the below BOM Details.';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Material Code</b></td>
                                    <td align="center"><b>Material Description</b></td>
                                    <td align="center"><b>ECR No</b></td><td align="center"><b>R No</b></td>
                                    <td align="center"><b>Verified By</b></td>
                                    <td align="center"><b>Verified By</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectname($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td>
                                        <td align="center">'.@$ecmno.'</td><td align="center">'.@$rev.'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier).'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier1).'</td></tr></table>';
                
                $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
                /*if(!empty($approver_list->drawing_bom_items)){
                $pdf=$bompath."/".$approver_list->drawing_bom_items;
                $newname="BOM - ".$approver_list->drawing_bom_main_code.".".substr($approver_list->drawing_bom_items,-3);
                $f2=getcwd()."/application/views/attachments/DRAWING/TEMP_BOM/".$newname;
                copy($pdf,$f2);
                }else{ $pdf='';}*/
                        
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->drawing_tot_model->sendingnewmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                //if(!empty($f2)){ unlink($f2); }   
                 }else{
                        
                        //$this->drawing_tot_model->updatemulti('1',$approver_list->drawing_bom_id);   
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject='BOM '.$this->drawing_tot_model->getStatusValue($bom_status).' - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        //$subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Your BOM document is <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Material Code</b></td>
                                    <td align="center"><b>Material Description</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectname($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td></tr></table>';
                      
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }
                
                
                }
        }
        //exit();
        
        redirect('inbox/drawing_tot/bommainverify1');
    }
    function bomapprove(){
        
        $data['title']="BOM";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="BOM Approval";
        $this->load->view('title',$titleData);   
           
        $getAdminList=$this->drawing_tot_model->getbomdata('3',$this->session->userdata("user_id"),'drawing_bom_approval','339'); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        //end of foreach loop
        // print_r($getAdminList);exit;
        
        
        foreach($getAdminList as $list)
        {
            $newpdf="NA";
            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);
            $dtdis="NA";
            if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    @$dtdis="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".@$list->drawing_bom_ecr."</a>";
                }else{
                  $dtdis="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                }
            }
            if($list->drawing_bom_rev == '999'){$rev = "Obsolete";}
            else{$rev = $list->drawing_bom_rev;}
            $typesupp="NA";
            if($list->typesupp=='1'){
                $typesupp="YES"." - ".@$list->doc_no;
            }elseif($list->typesupp=='2'){
                $typesupp="NO";
            }
            
            $ver1=$this->employeedetails->getName($list->drawing_bom_verifier);
            if(empty($list->drawing_bom_verifier)){
                $ver1="NA";
            }
            $ver2=$this->employeedetails->getName($list->drawing_bom_verifier1);
            if(empty($list->drawing_bom_verifier1)){
                $ver2="NA";
            }
            
            $ass_drw="NA";
            if(!empty($list->assm_drawing)){
                $ass_drw=$list->assm_drawing;
            }
            
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);//<td>".$hislist->bom_comment."</td>
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor4".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='4'  title='Approve' onClick='getReasonBox(".$i.",4)'' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor6".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='5'  title='Revert' onClick='getReasonBox(".$i.",5)' name='approve".$i."'>
                    </span>&nbsp;     
                <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea></td>
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectname($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_items."/".$this->drawing_tot_model->categoryname($list->type)."'>BOM</a></td>
                <!--<td>".$newpdf."</td>-->        
                <td>".@$rev."</td>        
                <td>".@$ass_drw."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".@$ver1."</td>        
                <td>".@$ver2."</td>        
                <td>".@$dtdis."</td>
                <td>".@$typesupp."</td>    
                <td>".@$hislist->bom_comment."</td></tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_bom_averification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bom_aedit(){
        
        $drawing_bom_fid=$this->input->post('drawing_bom_fid');
        //$bom_status=$this->input->post('bom_status');
        //print_r($this->input->post('drawing_bom_fid'));
        for($d=0;$d<count($drawing_bom_fid);$d++){ 
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){ 
        $approver=$this->drawing_tot_model->getbomfields($drawing_bom_fid[$d]);
        foreach($approver as $approver_list);
        if(($approver_list->bomtype=='385' || $approver_list->bomtype=='386') && ($bom_status=='4')){
        //if(($approver_list->bomtype=='385' || $approver_list->bomtype=='386') && ($bom_status=='4'))){    
            $update_main=array('drawing_bom_status'=>'10');
        }else{
            $update_main=array('drawing_bom_status'=>$bom_status,'timestampupdate'=>date('Y-m-d H:i:s'));
        }//print_r($update_main);
        $this->drawing_tot_model->updatebomfinal($update_main,$drawing_bom_fid[$d]);
        
        $bom_comment=$this->input->post('bom_comment'.($d+1));
        if(empty($bom_comment)){ $bom_comment="BOM Approved"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_fid[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
            $ccverify="";
            if($approver_list->drawing_bom_verifier){ $ccverify.=",".$this->employeedetails->getMailId($approver_list->drawing_bom_verifier); }
            if($approver_list->drawing_bom_verifier1){ $ccverify.=",".$this->employeedetails->getMailId($approver_list->drawing_bom_verifier1); }
            
                        if($bom_status=='4'){
                        
                        $ecmno='-';if(!empty($approver_list->drawing_bom_ecr)){ $ecmno=$approver_list->drawing_bom_ecr; }    
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com"; 
                        if(base_url()=="http://192.168.140.5/rewamp/"){ $to=$from;$cc=''; }else{ $to="documentcontrol@medha.com"; $cc='planning@medha.com,'.$this->employeedetails->getMailId($approver_list->drawing_bom_created).$ccverify; }
                        
                        if($approver_list->drawing_bom_rev == '999'){$rev = "Obsolete";}
                        else{$rev = $approver_list->drawing_bom_rev;}
                        
                        //$cc='';
                        $subject='';
                        $subject='BOM Details - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Please find the below BOM Details.';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Material Code</b></td>
                                    <td align="center"><b>Material Description</b></td>
                                    <td align="center"><b>ECR No</b></td><td align="center"><b>R No</b></td>
                                    <td align="center"><b>Verified By</b></td>';
                        if(!empty($approver_list->drawing_bom_verifier1)){
                        $body.='<td align="center"><b>Verified By</b></td>'; }
                        $body.='<td align="center"><b>Approved By</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectname($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td>
                                        <td align="center">'.@$ecmno.'</td><td align="center">'.@$rev.'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier).'</td>';
                        if(!empty($approver_list->drawing_bom_verifier1)){
                        $body.='<td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier1).'</td>';    }                                       
                        $body.='<td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_approval).'</td></tr></table>';
                
                $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
                /*if(!empty($approver_list->drawing_bom_items)){
                $pdf=$bompath."/".$approver_list->drawing_bom_items;
                $newname="BOM - ".$approver_list->drawing_bom_main_code.".".substr($approver_list->drawing_bom_items,-3);
                $f2=getcwd()."/application/views/attachments/DRAWING/TEMP_BOM/".$newname;
                copy($pdf,$f2);
                }else{ $pdf='';}*/
                        
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->drawing_tot_model->sendingnewmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                //if(!empty($f2)){ unlink($f2); }
                        }else{
                        
                        //$this->drawing_tot_model->updatemulti('1',$approver_list->drawing_bom_id);   
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject='BOM '.$this->drawing_tot_model->getStatusValue($bom_status).' - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        //$subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Your BOM document is <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Material Code</b></td>
                                    <td align="center"><b>Material Description</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectname($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td></tr></table>';
                      
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }
                
                
                }
        }
        //exit();
        
        redirect('inbox/drawing_tot/bomapprove');
    }
    function bomreceive(){
        
        $data['title']="BOM";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="BOM Receive";
        $this->load->view('title',$titleData);   
           
        $getAdminList=$this->drawing_tot_model->getDCDReclist($this->session->userdata("user_id")); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        
        
        foreach($getAdminList as $list)
        {
            $nav_tools['tr'].="<tr>
                <td><input type='checkbox'   title='Approve'  name='dwg_received".$i."' ></td>
                <td><input type='hidden' id='type".$i."' name='type".$i."' value='".$list->type."' />"
                    . "<input type='hidden' id='bom_history_id".$i."' name='bom_history_id".$i."' value='".$list->bom_history_id."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td>".$list->bom_version."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_items."/".$this->drawing_tot_model->categoryname($list->type)."'>BOM</a></td>
                </tr>";
            
            $i++;
        }
        $nav_tools['line_count']=$i;
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_bom_receive',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bomextend(){
        
        $data['title']="BOM";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="BOM Extend";
        $this->load->view('title',$titleData);   
           
        $getAdminList=$this->drawing_tot_model->getbomdata('10',$this->session->userdata("user_id"),'drawing_bom_created','339'); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        
        
        foreach($getAdminList as $list)
        {
            $nav_tools['tr'].="<tr>
                <td><input type='checkbox'   title='Approve'  name='dwg_received".$i."' >
                    <br><!--<textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea>--></td>
                <td><input type='checkbox'   title='Approve1'  name='dwg_received1".$i."' ></td>       
                <td><input type='hidden' id='bom_history_id".$i."' name='bom_history_id".$i."' value='".$list->drawing_bom_fid."' />
                    <a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td>".$list->drawing_bom_rev."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_items."/".$this->drawing_tot_model->categoryname($list->type)."'>BOM</a></td>
                </tr>";
            
            $i++;
        }
        $nav_tools['line_count']=$i;
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_bom_extend',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bomreceiveatp(){
        
        $type=$this->uri->segment(4);
        $doc=$this->drawing_tot_model->categoryname($type);
        
        
        $data['title']=$doc;
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']=$doc." Receive";
        $this->load->view('title',$titleData); 
        $nav_tools['doc']=$doc;      
           
        $getAdminList=$this->drawing_tot_model->getDCDReclistatp($this->session->userdata("user_id"),$type); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        // print_r($getAdminList);exit;
        
        foreach($getAdminList as $list)
        {
            $nav_tools['tr'].="<tr>
                <td><input type='checkbox'   title='Approve'  name='dwg_received".$i."' ></td>
                <td>
                <input type='hidden' id='type".$i."' name='type".$i."' value='".$list->type."' />
                <input type='hidden' id='bom_history_id".$i."' name='bom_history_id".$i."' value='".$list->bom_history_id."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectname($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td>".$list->bom_version."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->drawing_bom_items."/".$doc."'>".$doc."</a></td>
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->bom_items_draft."/".$doc."'>".$doc."</a></td>
                </tr>";
            
            $i++;
        }
        $nav_tools['line_count']=$i;
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_bom_receive_atp',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function updatedcdreceived(){
        $bom_history_id=$this->input->post('bom_history_id');
        $line_count=$this->input->post('line_count');
        
        for($i=1;$i<$line_count;$i++){
                    $dwg_received=isset($_POST['dwg_received'.$i]) ? 1 : 0;
                    
                    if($dwg_received =='1'){ 
                        $empcode=$this->session->userdata("user_id");
                        $update_array=array('bom_type'=>'4','timestamp'=>date('Y-m-d H:i:s'),'bom_comment'=>'Documents received');
                        //print_r($update_array);
                        $this->drawing_tot_model->updatedcdreceiver($update_array,$_POST['bom_history_id'.$i]);
                        /*$cnt_value=$this->drawing_tot_model->getcountDCD($_POST['bom_history_id'.$i],$_POST['release_no'.$i]);
                        if($cnt_value =='0'){
                             $update_array_new=array('drawing_bom_status'=>'9');
                        
                             $this->drawing_master->updatebomfinal($update_array_new,$_POST['drawingid'.$i],$_POST['dwg_totid'.$i]);
                            }*/
                        }
                        $type=$_POST['type'.$i];
        }
        if($type =='339'){
                redirect('inbox/drawing_tot/bomreceive');
        }else{
            redirect('inbox/drawing_tot/bomreceiveatp/'.$type);
        }
         
    }
    function updatedcdextend(){
        $bom_history_id=$this->input->post('bom_history_id');
        $line_count=$this->input->post('line_count');
        
        for($i=1;$i<$line_count;$i++){
                    $dwg_received=isset($_POST['dwg_received'.$i]) ? 1 : 0;
                    $dwg_received1=isset($_POST['dwg_received1'.$i]) ? 1 : 0;
                    
                    if($dwg_received =='1' && $dwg_received1 =='1'){ 
                        $empcode=$this->session->userdata("user_id");
                        //$update_array=array('bom_type'=>'2','timestamp'=>date('Y-m-d H:i:s'),'bom_comment'=>'Documents received');
                        $update_array=array('drawing_bom_status'=>'4','timestampupdate'=>date('Y-m-d H:i:s'));
                        //print_r($update_array);
                        $this->drawing_tot_model->updatebomfinal($update_array,$_POST['bom_history_id'.$i]);
                        
                        $history_array=array('drawing_bom_id'=>$_POST['bom_history_id'.$i],
                                            'bom_status'=>'10',
                                            'bom_type'=>'2',
                                            'bom_associate'=>$this->session->userdata("user_id"),
                                            'bom_comment'=>'EXTENDED');
                        //print_r($history_array);
                        $this->drawing_tot_model->inserthisNtry($history_array);
                        }
                        //$type=$_POST['type'.$i];
        }
        //if($type =='339'){
                redirect('inbox/drawing_tot/bomextend');
        //}else{
            redirect('inbox/drawing_tot/bomreceiveatp/'.$type);
        //}
         
    }
    function attachmentdwn()
    {
        $file=$this->uri->segment(4);
        $type=$this->uri->segment(5);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/attachments/DRAWING/BOM/'.$file);
        force_download($type.".".substr($file,-3),$path);
    }
    function attachmentdwnatp()
    {
        $file=$this->uri->segment(4);
        $type=$this->uri->segment(5);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/attachments/DRAWING/BOM/'.$file);
        force_download($type.".".substr($file,-3),$path);
    }
    function attachmentdwnatpnew()
    {
        $file=$this->uri->segment(4);
        $type=$this->uri->segment(5);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/attachments/DRAWING/BOM/'.$file);
        force_download($type.".".substr($file,-3),$path);
    }
    /*function attachmentdwnatpdraft()
    {
        $file=$this->uri->segment(4);
        $type=$this->uri->segment(5);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/attachments/DRAWING/BOM/'.$file);
        force_download($type.".".substr($file,-3),$path);
    }*/
    function atpmainverify(){
       
        $type=$this->uri->segment(4);
        $doc=$this->drawing_tot_model->categoryname($type);
        
        
        $data['title']=$doc;
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']=$doc." Verification";
        $this->load->view('title',$titleData);
        $nav_tools['doc']=$doc; 
          
        $getAdminList=$this->drawing_tot_model->getbomdata('1',$this->session->userdata("user_id"),'drawing_bom_verifier',$type); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;

        $nav_tools['hod']=$this->utilities->selectionBox(
                array('select_name'=>'hod',
                    'select_id'=>'hod',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.`delete1`="0" ',
                    'condition'=>'and (user_master.`ass_role`="HEAD" OR user_master.`ass_role`="DR") and (user_master.`loc`="MSDC" OR user_master.`loc`="MSRO" )',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>''));
        
        foreach($getAdminList as $list)
        {
            $newpdf="NA";
            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            $link="NA";
            if(!empty($list->bom_items_attachment)){
                $link="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatpnew/".$list->bom_items_attachment."/".$doc."'>".$doc."</a>";
            }
            $field2="NA";if(!empty($list->bom_items_draft)){ $field2="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->bom_items_draft."/".$doc."'>".$doc."</a>"; }
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);$dtdis="NA";
            if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    $dtdis="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".$list->drawing_bom_ecr."</a>";
                }else{
                  $dtdis="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                }
            }
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);//<td>".$hislist->bom_comment."</td>
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor2".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='2'  title='Approve' onClick='getReasonBox(".$i.",2)'' name='approve".$i."' >
                    &nbsp;</span>
                    <!--<span id='rcolor6".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    &nbsp;</span>-->
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='5'  title='Revert' onClick='getReasonBox(".$i.",5)' name='approve".$i."'>
                    </span>&nbsp; 
                    <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea>
                     <br><span hidden id='showdocument".$i."'><input type='file' size='6' id='drawing_bom_finalpdf".$i."' name='drawing_bom_finalpdf".$i."' /></span></td>
                <td>
                <input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".@$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->drawing_bom_items."/".$doc."'>".$doc."</a></td>
                <td>".$field2."</td>
                <!--<td>".$link."</td>-->
                <td>".$newpdf."</td>
                <td>".$list->drawing_bom_rev."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".@$dtdis."</td>    
                <td>".$list->cnote."  -  ".$list->rchange."</td>  
                <td>".@$hislist->bom_comment."</td></tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_atp_vverification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function sdmainverify1(){
        
        $type=$this->uri->segment(4);
        $doc=$this->drawing_tot_model->categoryname($type);
        
        $data['title']=$doc;
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        
        $titleData['title']=$doc." Verification";
        $this->load->view('title',$titleData);   
        $nav_tools['doc']=$doc;  
        
        $getAdminList=$this->drawing_tot_model->getbomdata('2',$this->session->userdata("user_id"),'drawing_bom_verifier1',$type); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        //end of foreach loop
        //print_r($getAdminList);
        $nav_tools['hod']=$this->utilities->selectionBox(
                array('select_name'=>'hod',
                    'select_id'=>'hod',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.`delete1`="0" ',
                    'condition'=>'and (user_master.`ass_role`="HEAD" OR user_master.`ass_role`="DR") and (user_master.`loc`="MSDC" OR user_master.`loc`="MSRO" )',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>'',
                    'required'=>true));
        
        foreach($getAdminList as $list)
        {
            $newpdf="NA";
            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);$dtdis="NA";
            if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    $dtdis="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".$list->drawing_bom_ecr."</a>";
                }else{
                  $dtdis="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                }
            }
            $field2="NA";if(!empty($list->bom_items_draft)){ $field2="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->bom_items_draft."/".$doc."'>".$doc."</a>"; }
            
            $ver1=$this->employeedetails->getName($list->drawing_bom_verifier);
            if(empty($list->drawing_bom_verifier)){
                $ver1="NA";
            }
            
            
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);//<td>".$hislist->bom_comment."</td>
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor3".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='3'  title='Approve' onClick='getReasonBox(".$i.",3)'' name='approve".$i."' >
                    &nbsp;</span>
                    <!--<span id='rcolor6".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    &nbsp;</span>-->
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='5'  title='Revert' onClick='getReasonBox(".$i.",5)' name='approve".$i."'>
                    </span>&nbsp;     
                <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea>
                    <br><span hidden id='showdocument".$i."'><input type='file' size='6' id='drawing_bom_finalpdf".$i."' name='drawing_bom_finalpdf".$i."' /></span></td>
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project)."</td>  
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->drawing_bom_items."/".$doc."'>$doc</a></td>
                <td>".$field2."</td>
                <td>".$newpdf."</td>
                <td>".$list->drawing_bom_rev."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".@$ver1."</td>        
                <!--<td>".$this->employeedetails->getName($list->drawing_bom_verifier1)."</td>-->        
                <td>".@$dtdis."</td>    
                <td>".$list->cnote."  -  ".$list->rchange."</td>
                <td>".@$hislist->bom_comment."</td></tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_sd_vverification1',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function atpapprove(){
        // echo "demo";exit;
        $type=$this->uri->segment(4);
        $doc=$this->drawing_tot_model->categoryname($type);
        $data['title']=$doc;
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']=$doc." Approval";
        $this->load->view('title',$titleData);   
        $nav_tools['doc']=$doc; 
           
        $getAdminList=$this->drawing_tot_model->getbomdata('3',$this->session->userdata("user_id"),'drawing_bom_approval',$type); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        //end of foreach loop
        // print_r($getAdminList);exit;
        
        
        foreach($getAdminList as $list)
        {
            
            $newpdf="NA";

            $bom_rev = "";
            $typesupp = "";
            $doc_no = "";


            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            $link="NA";
            if(!empty($list->bom_items_attachment)){
                $link="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatpnew/".$list->bom_items_attachment."/".$doc."'>".$doc."</a>";
            }
            $link3 = "NA";
            if(!empty($list->bom_items_draft)){
               $link3="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->bom_items_draft."/".$list->bom_items_draft."'>".$doc."</a>";
            }
            $link5 = "NA";
            if(!empty($list->drawing_bom_ecr)){
                @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);//if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    $link5="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".$list->drawing_bom_ecr."</a>";
                }else{
                  $link5="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                    }
            }
            if(@$list->drawing_bom_rev == "999"){
                $bom_rev = "Obsolete";

            }
            else{
                $bom_rev = $list->drawing_bom_rev;

            }
            if(@$list->typesupp == '1'){
                $typesupp = "Yes";

            }

            if(@$list->doc_no !=""){
                    $doc_no= $list->doc_no;
            }
            $ver = "NA";
            if(@$list->drawing_bom_verifier != ""){
                $ver = $this->employeedetails->getName($list->drawing_bom_verifier);
            }
            $ver1 = "NA";
            if(@$list->drawing_bom_verifier1 != ""){
                $ver1 = $this->employeedetails->getName($list->drawing_bom_verifier1);
            }
             $typeecr = "NA";
             if(@$list->typeecr == '1'){
                $typeecr = "Yes";

            }
             if(@$list->typeecr == '2'){
                $typeecr = "No";

            }
            $typesupp = "NA";
            if($list->typesupp == '1'){
                $typesupp = "YES";

            }
            elseif ($list->typesupp == '2') {
                $typesupp = "NO";
            }
            $doc_no = "NA";
            if($list->doc_no != ""){
                $doc_no = $list->doc_no;
            }
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);
            //$ecrno="24227";
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);//<td>".$hislist->bom_comment."</td>
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor4".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='4'  title='Approve' onClick='getReasonBox(".$i.",4)'' name='approve".$i."' >
                    &nbsp;</span>
                    <!--<span id='rcolor6".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    &nbsp;</span>-->
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='5'  title='Revert' onClick='getReasonBox(".$i.",5)' name='approve".$i."'>
                    </span>&nbsp;     
                <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea></td>
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->drawing_bom_items."/".$list->drawing_bom_items."'>".$doc."</a></td>
                <td>".$link3."</td>
                <!--<td>".$link."</td>-->
                <td>".$newpdf."</td>
                <td>".$bom_rev."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".$ver."</td>        
                <td>".$ver1."</td>        
                <td>".@$link5."</td>    
                <td>".$list->cnote."  -  ".$list->rchange."</td>
                <td>".@$typesupp."-".@$doc_no."</td>
                <td>".@$hislist->bom_comment."</td>

              
                </tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_atp_averification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bom_atp_vedit(){
        
        $drawing_bom_fid=$this->input->post('drawing_bom_fid');
        //$type=$this->input->post('type');
        //$bom_status=$this->input->post('bom_status');
        //print_r($this->input->post('drawing_bom_fid'));
        for($d=0;$d<count($drawing_bom_fid);$d++){ 
            
        $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
        $bom_items ="drawing_bom_finalpdf".($d+1);
        
        if(@$_FILES['drawing_bom_finalpdf'.($d+1)]['name']!=''){
                    $config['upload_path'] = $bompath;       
                    $config['allowed_types'] = '*';
                    $config['encrypt_name'] = TRUE;
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $this->upload->do_upload($bom_items);
                    $file_data_two=$this->upload->data();
                    $finallink=$file_data_two['file_name'];
                    $file=$file_data_two['file_name'];
                    
        }
        else{
                $file="";
        }
            
            
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){ 
        $approver=$this->drawing_tot_model->getbomfields($drawing_bom_fid[$d]);
        foreach($approver as $approver_list);
        $status_var="verify";
        if(empty($approver_list->drawing_bom_verifier1) && $bom_status =='2'){
        $bom_status="3";  $status_var="approve";  $verify_hod=$approver_list->drawing_bom_approval;
        }
        else{
            $verify_hod=$approver_list->drawing_bom_verifier1;
        }
        $update_main=array('drawing_bom_status'=>$bom_status
            //,'drawing_bom_approval'=>$this->input->post('hod')
                ,'drawing_bom_finalpdf'=>$file);
        //print_r($update_main);
        $this->drawing_tot_model->updatebomfinal($update_main,$drawing_bom_fid[$d]);
        
        $bom_comment=$this->input->post('bom_comment'.($d+1));
        if(empty($bom_comment)){ $bom_comment=$this->drawing_tot_model->categoryname($approver_list->type)." Verified"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_fid[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
        
        
        
        
        
        
                        if($bom_status=='2' || $bom_status=='3'){
                        
                        $ecmno='-';if(!empty($approver_list->drawing_bom_ecr)){ $ecmno=$approver_list->drawing_bom_ecr; }    
                            
                        if($approver_list->drawing_bom_rev == '999'){$rev = "Obsolete";}
                        else{$rev = $approver_list->drawing_bom_rev;}
                        
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($verify_hod);
                        $cc=$from.','.$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' Details - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Sir/Madam,</i><br /></br>';
                        $body.='Please '.$status_var.' the below '.$this->drawing_tot_model->categoryname($approver_list->type).' Details.</br></br>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Document No</b></td>
                                    <td align="center"><b>Document Title</b></td>
                                    <td align="center"><b>ECR No</b></td>
                                    <td align="center"><b>R No</b></td>
                                    <td align="center"><b>Verified By</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectnamemultiple($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td>
                                        <td align="center">'.@$ecmno.'</td>
                                        <td align="center">'.@$rev.'</td>    
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier).'</td></tr></table>';
                
                $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
                /*if(!empty($approver_list->drawing_bom_items)){
                $pdf=$bompath."/".$approver_list->drawing_bom_items;
                $newname=$this->drawing_tot_model->categoryname($approver_list->type)." - ".$approver_list->drawing_bom_main_code.".".substr($approver_list->drawing_bom_items,-3);
                $f2=getcwd()."/application/views/attachments/DRAWING/TEMP_BOM/".$newname;
                copy($pdf,$f2);
                }else{ $pdf='';}*/
                        
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->drawing_tot_model->sendingnewmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                //if(!empty($f2)){ unlink($f2); }
                        }else{
                        
                        //$this->drawing_tot_model->updatemulti('1',$approver_list->drawing_bom_id);   
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' '.$this->drawing_tot_model->getStatusValue($bom_status).' - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        //$subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.=" Your ".$this->drawing_tot_model->categoryname($approver_list->type).' document is <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Document No</b></td>
                                    <td align="center"><b>Document Title</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectnamemultiple($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td></tr></table>';
                      
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }
                
                
                }
        }
        //exit();
        redirect('inbox/drawing_tot/atpmainverify/'.$approver_list->type);
        //redirect('inbox/drawing_tot/'.strtolower($this->drawing_tot_model->categoryname($approver_list->type)).'mainverify/'.$approver_list->type);
    }
    function bom_atp_vedit1(){
        
        $drawing_bom_fid=$this->input->post('drawing_bom_fid');
        //$bom_status=$this->input->post('bom_status');
        //print_r($this->input->post('drawing_bom_fid'));
        for($d=0;$d<count($drawing_bom_fid);$d++){ 
            
        $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
        $bom_items ="drawing_bom_finalpdf".($d+1);
        
        if(@$_FILES['drawing_bom_finalpdf'.($d+1)]['name']!=''){
                    $config['upload_path'] = $bompath;       
                    $config['allowed_types'] = '*';
                    $config['encrypt_name'] = TRUE;
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $this->upload->do_upload($bom_items);
                    $file_data_two=$this->upload->data();
                    $finallink=$file_data_two['file_name'];
                    $file=$file_data_two['file_name'];
                    
        }
        else{
                $file="";
        }
            
            
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){ 
        $approver=$this->drawing_tot_model->getbomfields($drawing_bom_fid[$d]);
        foreach($approver as $approver_list);
        
        $update_main=array('drawing_bom_status'=>$bom_status
                ,'drawing_bom_finalpdf'=>$file);
        //$update_main=array('drawing_bom_status'=>$bom_status,'drawing_bom_approval'=>$this->input->post('hod'));
        //print_r($update_main);
        $this->drawing_tot_model->updatebomfinal($update_main,$drawing_bom_fid[$d]);
        
        $bom_comment=$this->input->post('bom_comment'.($d+1));
        if(empty($bom_comment)){ $bom_comment=$this->drawing_tot_model->categoryname($approver_list->type)." Verified"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_fid[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
        
        
        
        
        
        
                        if($bom_status=='3'){
                         $ecmno='-';if(!empty($approver_list->drawing_bom_ecr)){ $ecmno=$approver_list->drawing_bom_ecr; }    
                         
                        if($approver_list->drawing_bom_rev == '999'){$rev = "Obsolete";}
                        else{$rev = $approver_list->drawing_bom_rev;}
                         
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_approval);
                        $cc=$from.','.$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' Details - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Sir/Madam,</i><br /></br>';
                        $body.='Please approve the below '.$this->drawing_tot_model->categoryname($approver_list->type).' Details.';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0" >
                                    <tr style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Material Code</b></td>
                                    <td align="center"><b>Material Description</b></td>
                                    <td align="center"><b>ECR No</b></td><td align="center"><b>R No</b></td>   
                                    <td align="center"><b>Verified By</b></td>
                                    <td align="center"><b>Verified By</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectname($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td>
                                        <td align="center">'.@$ecmno.'</td><td align="center">'.@$rev.'</td> 
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier).'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier1).'</td></tr></table>';
                
                $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
                /*if(!empty($approver_list->drawing_bom_items)){
                $pdf=$bompath."/".$approver_list->drawing_bom_items;
                $newname=$this->drawing_tot_model->categoryname($approver_list->type)." - ".$approver_list->drawing_bom_main_code.".".substr($approver_list->drawing_bom_items,-3);
                $f2=getcwd()."/application/views/attachments/DRAWING/TEMP_BOM/".$newname;
                copy($pdf,$f2);
                }else{ $pdf='';}*/
                        
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->drawing_tot_model->sendingnewmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                //if(!empty($f2)){ unlink($f2); }   
                 }else{
                        
                        //$this->drawing_tot_model->updatemulti('1',$approver_list->drawing_bom_id);   
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' '.$this->drawing_tot_model->getStatusValue($bom_status).' - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        //$subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        //$body.=$this->drawing_tot_model->categoryname($approver_list->type).' status is on <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        $body.=" Your ".$this->drawing_tot_model->categoryname($approver_list->type).' document is <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Material Code</b></td>
                                    <td align="center"><b>Material Description</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectname($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td></tr></table>';
                      
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }
                
                
                }
        }
        //exit();
        redirect('inbox/drawing_tot/sdmainverify1/'.$approver_list->type);
        //redirect('inbox/drawing_tot/'.$this->drawing_tot_model->categoryname($approver_list->type).'mainverify1');
    }
    function bom_atp_aedit(){
        
        $drawing_bom_fid=$this->input->post('drawing_bom_fid');
        //$bom_status=$this->input->post('bom_status');
        //print_r($this->input->post('drawing_bom_fid'));
        for($d=0;$d<count($drawing_bom_fid);$d++){ 
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){ 
        $approver=$this->drawing_tot_model->getbomfields($drawing_bom_fid[$d]);
        foreach($approver as $approver_list);
        
        $update_main=array('drawing_bom_status'=>$bom_status,'timestampupdate'=>date('Y-m-d H:i:s'));
        //print_r($update_main);
        $this->drawing_tot_model->updatebomfinal($update_main,$drawing_bom_fid[$d]);
        
        $bom_comment=$this->input->post('bom_comment'.($d+1));
        if(empty($bom_comment)){ $bom_comment=$this->drawing_tot_model->categoryname($approver_list->type)." Approved"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_fid[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
            $ccverify="";
            if($approver_list->drawing_bom_verifier){ $ccverify.=",".$this->employeedetails->getMailId($approver_list->drawing_bom_verifier); }
            if($approver_list->drawing_bom_verifier1){ $ccverify.=",".$this->employeedetails->getMailId($approver_list->drawing_bom_verifier1); }
            
                        if($bom_status=='4'){
                        
                        $ecmno='-';if(!empty($approver_list->drawing_bom_ecr)){ $ecmno=$approver_list->drawing_bom_ecr; }    
                        
                        if($approver_list->drawing_bom_rev == '999'){$rev = "Obsolete";}
                        else{$rev = $approver_list->drawing_bom_rev;}
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to="documentcontrol@medha.com";
                        $cc=$this->employeedetails->getMailId($approver_list->drawing_bom_created).$ccverify;
                        //$cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' Details - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Please find the below '.$this->drawing_tot_model->categoryname($approver_list->type).' Details.<br /></br>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                    <td align="center"><b>Project </b></td>
                                    <td align="center"><b>Document No</b></td>
                                    <td align="center"><b>Document Title</b></td>
                                    <td align="center"><b>ECR No</b></td><td align="center"><b>R No</b></td>
                                    <td align="center"><b>Verified By</b></td>';
                        if(!empty($approver_list->drawing_bom_verifier1)){
                        $body.='<td align="center"><b>Verified By</b></td>'; }
                        $body.='<td align="center"><b>Approved By</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectnamemultiple($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td>
                                        <td align="center">'.@$ecmno.'</td><td align="center">'.@$rev.'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier).'</td>';
                        if(!empty($approver_list->drawing_bom_verifier1)){
                        $body.='<td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier1).'</td>';    }                                       
                        $body.='<td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_approval).'</td></tr></table>';
                
                $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
                /*if(!empty($approver_list->drawing_bom_items)){
                $pdf=$bompath."/".$approver_list->drawing_bom_items;
                $newname=$this->drawing_tot_model->categoryname($approver_list->type)." - ".$approver_list->drawing_bom_main_code.".".substr($approver_list->drawing_bom_items,-3);
                $f2=getcwd()."/application/views/attachments/DRAWING/TEMP_BOM/".$newname;
                copy($pdf,$f2);
                }else{ $pdf='';}*/
                        
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->drawing_tot_model->sendingnewmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                //if(!empty($f2)){ unlink($f2); }
                        }else{
                        
                        //$this->drawing_tot_model->updatemulti('1',$approver_list->drawing_bom_id);   
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' '.$this->drawing_tot_model->getStatusValue($bom_status).' - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        //$subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.="Your ".$this->drawing_tot_model->categoryname($approver_list->type).' document is <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Document No</b></td>
                                    <td align="center"><b>Document Title</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectnamemultiple($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td></tr></table>';
                      
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }
                
                
                }
        }
        //exit();
        redirect('inbox/drawing_tot/atpapprove/'.$approver_list->type);
        //redirect('inbox/drawing_tot/'.strtoupper($bom_comment=$this->drawing_tot_model->categoryname($approver_list->type)).'approve');
    }
    
    function sdmainverify(){
        
        $type=$this->uri->segment(4);
        $doc=$this->drawing_tot_model->categoryname($type);
        
        $data['title']=$doc;
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        $titleData['title']=$doc." Verification";
        $this->load->view('title',$titleData);   
        $nav_tools['doc']=$doc;   
        $getAdminList=$this->drawing_tot_model->getbomdata('1',$this->session->userdata("user_id"),'drawing_bom_verifier',$type); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        //end of foreach loop
        //print_r($getAdminList);
        $nav_tools['hod']=$this->utilities->selectionBox(
                array('select_name'=>'hod',
                    'select_id'=>'hod',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'user_master'),
                    'table_fields'=>array(array('user_master','empcode'),
                      array('user_master','empname')),
                    'default_condition'=>'user_master.`delete1`="0" ',
                    'condition'=>'and (user_master.`ass_role`="HEAD" OR user_master.`ass_role`="DR") and (user_master.`loc`="MSDC" OR user_master.`loc`="MSRO" )',
                    'order_by'=>array(array('user_master','empname','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>''));
        
        foreach($getAdminList as $list)
        {
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);
            if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    $dtdis="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".$list->drawing_bom_ecr."</a>";
                }else{
                  $dtdis="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                }
            }
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor2".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='2'  title='Approve' onClick='getReasonBox(".$i.",2)'' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor6".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='5'  title='Revert' onClick='getReasonBox(".$i.",5)' name='approve".$i."'>
                    </span>&nbsp;     
                <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea></td>
                <td><input type='file' size='6' id='drawing_bom_finalpdf".$i."' name='drawing_bom_finalpdf".$i."' /></td>
                <td>
                <input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->drawing_bom_fid."</a></td>
                <td>".$this->drawing_tot_model->getprojectname($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->drawing_bom_items."/".$doc."'>$doc</a></td>
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->bom_items_draft."/".$doc."'>$doc</a></td>
                <td>".$list->drawing_bom_rev."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".@$dtdis."</td>    
                </tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_sd_vverification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function sdapprove(){
        $type=$this->uri->segment(4);
        $doc=$this->drawing_tot_model->categoryname($type);
        
        $data['title']=$doc;
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']=$doc." Approval";
        $this->load->view('title',$titleData);   
        $nav_tools['doc']=$doc;  
           
        $getAdminList=$this->drawing_tot_model->getbomdata('3',$this->session->userdata("user_id"),'drawing_bom_approval',$type); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        //end of foreach loop
        //print_r($getAdminList);
        
        
        foreach($getAdminList as $list)
        {
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);
            if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    $dtdis="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".$list->drawing_bom_ecr."</a>";
                }else{
                  $dtdis="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                }
            }
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor4".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='4'  title='Approve' onClick='getReasonBox(".$i.",4)'' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor6".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='6' title='Reject' onClick='getReasonBox(".$i.",6)' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='5'  title='Revert' onClick='getReasonBox(".$i.",5)' name='approve".$i."'>
                    </span>&nbsp;     
                <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea></td>
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->drawing_bom_fid."</a></td>
                <td>".$this->drawing_tot_model->getprojectname($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->drawing_bom_items."/".$doc."'>$doc</a></td>
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->bom_items_draft."/".$doc."'>$doc</a></td>
                <td>".$list->drawing_bom_rev."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_verifier)."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_verifier1)."</td>        
                <td>".@$dtdis."</td>    
                </tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_sd_averification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    
    function cftlist(){
        
        $data['title']="CFT";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="CFT List";
        $this->load->view('title',$titleData);   
           
        $getAdminList=$this->drawing_tot_model->getcftdata2('0'); //to get all records under HEAD  from db
        //echo $this->db->last_query();exit;
        $nav_tools['tr']="";$i=1;
        //print_r($getAdminList);
        foreach($getAdminList as $list)
        {
            $getAdminListh=$this->drawing_tot_model->gettotmomedit2($list->dwg_mom_id,4);
            foreach($getAdminListh as $dwg_arc_list);
             $dwg_respons=array();
            $dwg_respons=explode(',',$dwg_arc_list->dwg_respons);//print_r($dwg_respons);
            $valuesstatust="<option value=''>--Select--</option>";
            $valuesnames=$this->drawing_tot_model->deptuser();//print_r($valuesnames);
                foreach($valuesnames as $j)
                {
                    //print_r($dwg_respons);
                    
                    // if(in_array($j->empcode,$dwg_respons)=='1'){  $sel="selected"; }
                    $valuesstatust.="<option value='".$j->empcode."'>".$j->empname."</option>";
                    $sel="";
                }
            
            $getAdminLisy=$this->drawing_tot_model->getcftdetailsstatus($list->dwg_mom_id,'1'); //to get all records under HEAD  from db
            foreach($getAdminLisy as $getAdminLisy_list);
            
            $getpLisy = $this->drawing_tot_model->getArraytable("drawing_tot_mom", " and project_cft='".@$dwg_arc_list->project_cft."' and cft_type='".@$dwg_arc_list->cft_type."'");
            
            foreach($getpLisy as $getpLisynew);
            $dis="";
            if(empty($dwg_arc_list->meeting_count)){ $dis="disabled"; }
            
            $nav_tools['tr'].="<tr>
                <!--<td style='width: 15px;'><input type='radio' value='2'  title='Approve' onClick='getReasonBox(".$i.",4)'' name='approve".$i."' $dis >&nbsp;&nbsp;
                    <input type='radio' value='1'  title='Revert' onClick='getReasonBox(".$i.",4)'' name='approve".$i."'$dis ></td> -->
               <td><select name='approve".$i."' id='approve".$i."' onchange= 'reassn_process(".$i.")'><option value=''>--Select--</option>
                <option value='11'>Converted to ECR</option><option value='12'>Converted to Doc</option><option value='13'>Not related to me</option><option value='14'>Rejected</option><option value='15'>Others</option><option value='16'>Close</option><option value='17'>Reassign</option></select><br><br>
                <select class='' id='dwg_respons".$i."' name='dwg_respons".$i."' style='display:none;'>".$valuesstatust."</select></td>
                <td><textarea style='width :105px; height:35px;' id='doc_details".$i."' class='textareawidth' name='doc_details".$i."'></textarea></td>
                <!--<td><textarea style='width :105px; height:35px;' id='ecr".$i."' class='textareawidth' name='ecr".$i."' placeholder='ECR0218-15687M'>".@$getAdminLisy_list->ecr."</textarea></td>-->

                <td>".date('d-m-Y',strtotime(@$dwg_arc_list->timestamp))."<input type='hidden' id='historyid' name='historyid[]' value='".$list->historyid."' /></td>
                <td>".$this->drawing_tot_model->getprojectname(@$getpLisynew->project_cft)."</td>
                <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/cfthistory/".@$dwg_arc_list->dwg_mom_id."'>".@$dwg_arc_list->dwg_mcode."</a></td>
                    <td>".$this->utilities->getShortText(@$dwg_arc_list->dwg_mcode)."</td>
                    <td>".@$dwg_arc_list->dwg_points."</td>
                    <td><textarea style='width :105px; height:35px;' id='root".$i."' class='textareawidth' name='root".$i."'>".@$dwg_arc_list->dwg_rootcause."</textarea></td>
                    <td><textarea style='width :105px; height:35px;' id='actn_plan".$i."' class='textareawidth' name='actn_plan".$i."'>".@$dwg_arc_list->dwg_action_plan."</textarea></td>
                    <td>".$this->drawing_tot_model->categoryname(@$dwg_arc_list->dwg_priority)."</td>
                    <td>".$this->drawing_tot_model->categoryname(@$dwg_arc_list->dwg_metrics)."</td>
                    <td>".$this->drawing_tot_model->categoryname(@$dwg_arc_list->dwg_metrics_category)."</td>
                    <td>".date('d-m-Y',strtotime(@$dwg_arc_list->dwg_t_date))."</td>
                    <td>".$this->drawing_tot_model->categoryname(@$dwg_arc_list->dwg_status)."</td>    
                    <!--<td>".@$dwg_arc_list->dwg_doc_details."</td>
                    <td>".date('d-m-Y',strtotime(@$dwg_arc_list->dwg_c_date))."</td>
                    <td>".$this->drawing_tot_model->categoryname(@$dwg_arc_list->dwg_task_status)."</td>
                    <td></td>--> 
                </tr>";
            
            $i++;
        }
            if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_cft',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
function cftupdate(){ 
        
    $historyid = $this->input->post('historyid');
       $dwg_res='';
        for($d=0;$d<count($historyid);$d++){ 
            $bom_status=$this->input->post('approve'.($d+1)); 
           
                if(!empty($bom_status)){ 
                    $doc_details=$this->input->post('doc_details'.($d+1));
                    if($bom_status=='17'){ 
                        $history_array =array('empcode'=>$this->input->post('dwg_respons'.($d+1)),
                                             'doc_details'=>$doc_details
                                            );                        
                    }else{
                        $history_array = array('status'=>$bom_status,
                                     'doc_details'=>$doc_details
                                     
                                     );
                    }
                    $this->drawing_tot_model->updatecft($history_array,$historyid[$d]);
                      
                    $approver=$this->drawing_tot_model->getcftfields($historyid[$d]);
                    foreach($approver as $approver_list);
                    
                    $dwg_mom_id = $approver_list->dwg_mom_id;
                    $status=$this->drawing_tot_model->getcftstatus($dwg_mom_id,'0');
                        if(empty($status)){
                            $update_main=array('dwg_task_status'=>'241','dwg_rootcause'=>$this->input->post('root'.($d+1)),'dwg_action_plan'=>$this->input->post('actn_plan'.($d+1)));
                         $this->drawing_tot_model->updatemom($update_main,$dwg_mom_id); 
                        }
                    // $update_main2=array('dwg_rootcause'=>$this->input->post('root'.($d+1)),'dwg_action_plan'=>$this->input->post('actn_plan'.($d+1)));
                    // $this->drawing_tot_model->updatemom($update_main2,$dwg_mom_id); 
                  }
        }
       redirect('inbox/drawing_tot/cftlist'); 
    }
        
      function cfthodlist(){
        
        $data['title']="CFT";   //msdpl list
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="CFT HOD List";
        $this->load->view('title',$titleData);   
           
        $getAdminListh=$this->drawing_tot_model->gettotmemom2(4,241);
       //print_r($getAdminListh);
        
       $nav_tools['tr']="";$i=1;
       
        foreach($getAdminListh as $dwg_arc_list)
        {
            // $getAdminLisy=$this->drawing_tot_model->getcftdetailsstatus($dwg_arc_list->dwg_mom_id,'2'); //to get all records under HEAD  from db
            $getAdminLisy=$this->drawing_tot_model->getcftdetailsstatus2($dwg_arc_list->dwg_mom_id); 
            foreach($getAdminLisy as $getAdminLisy_list);
            //$sel="";
            $dwg_respons=array();
            $dwg_respons=explode(',',$dwg_arc_list->dwg_respons);//print_r($dwg_respons);
            $valuesstatust="<option value=''>--Select--</option>";
            $valuesnames=$this->drawing_tot_model->deptuser();//print_r($valuesnames);
                foreach($valuesnames as $j)
                {
                    //print_r($dwg_respons);
                    
                    if(in_array($j->empcode,$dwg_respons)=='1'){  $sel="selected"; }
                    $valuesstatust.="<option value='".$j->empcode."' ".@$sel." >".$j->empname."</option>";
                    $sel="";
                }
            
            
            //$nav_tools['tr']="";$i=1;
             @$ecrno=$this->drawing_tot_model->getecrno(@$getAdminLisy_list->ecr);
            $revwcommnt = $this->drawing_tot_model->getSingleValue("drawing_tot_cft"," and dwg_mom_id='".$dwg_arc_list->dwg_mom_id."' and status IN(11,12,13,14,15,16)","status");
            $remar=$this->drawing_tot_model->getSingleValue("drawing_tot_cft"," and dwg_mom_id='".$dwg_arc_list->dwg_mom_id."' and status IN(11,12,13,14,15,16)","doc_details");
             
            $nav_tools['tr'].="<tr>
                <td><input type='hidden' id='dwg_mom_id' name='dwg_mom_id[]' value='".$dwg_arc_list->dwg_mom_id."' />
                    <!--<input type='radio' value='160'  title='Approve' onClick='' name='approve".$i."'>
                    <input type='radio' value='159'  title='Revert' onClick='getReasonBox(".$i.",159)'' name='approve".$i."' >-->
                    <select name='approve".$i."' style = 'width:110px'><option value=''>--Select--</option>
                        <option value='17'>Reassign</option><option value='140'>Rejected</option><option value='160'>Completed</option></select>
                        <textarea style='width :105px; height:35px;' id='mereview".$i."' class='textareawidth' name='mereview".$i."' required='required'></textarea></td>
                <td><select class='' id='dwg_respons".$i."' name='dwg_respons".$i."' style=' width:110px;' >".$valuesstatust."</select>
                    <input type='hidden' id='dwg_respons_code".$i."' name='dwg_respons_code".$i."' value='".$dwg_arc_list->dwg_respons."' /></td>
                <td>".$this->drawing_tot_model->ecrstatus($revwcommnt)."</td>
                <td>".$remar."</td>
                <!--<td>".@$getAdminLisy_list->ecr."</td>-->
                <td>".date('d-m-Y',strtotime($dwg_arc_list->timestamp))."</td>
                    <td><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/cfthistory/".$dwg_arc_list->dwg_mom_id."'>".$dwg_arc_list->dwg_mcode."</a></td>
                    <td>".$this->utilities->getShortText($dwg_arc_list->dwg_mcode)."</td>
                    <td>".$dwg_arc_list->dwg_points."</td>
                   
                    
                    <td> <textarea style='width :105px; height:35px;' id='root".$i."' class='textareawidth' name='root".$i."'>".@$dwg_arc_list->dwg_rootcause."</textarea></td>
                    <td><textarea style='width :105px; height:35px;' id='actn_plan".$i."' class='textareawidth' name='actn_plan".$i."'>".@$dwg_arc_list->dwg_action_plan."</textarea></td>
                    <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_priority)."</td>
                    <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_metrics)."</td>
                    <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_metrics_category)."</td>
                    <td>".date('d-m-Y',strtotime($dwg_arc_list->dwg_t_date))."</td>
                    <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_status)."</td>    
                    <!--<td>".$dwg_arc_list->dwg_doc_details."</td>
                    <td>".date('d-m-Y',strtotime($dwg_arc_list->dwg_c_date))."</td>
                    <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_task_status)."</td>
                    <td></td>--> 
                </tr>";
            
            $i++;
        }
            if($this->session->userdata("user_id")=='902128' || $this->session->userdata("user_id")=='903916' || $this->session->userdata("user_id")=='900064' || $this->session->userdata("user_id")=='900035'){
                $this->load->view('inbox/drawing_cft_hodlist',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
     function cfthodupdate(){ 
     
        $dwg_mom_id=$this->input->post('dwg_mom_id');//print_r($dwg_mom_id);
       
        for($d=0;$d<count($dwg_mom_id);$d++){ 
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){
                    $update_main=array('dwg_task_status'=>$bom_status,'mereview'=>$this->input->post('mereview'.($d+1)),'dwg_rootcause'=>$this->input->post('root'.($d+1)),'dwg_action_plan'=>$this->input->post('actn_plan'.($d+1)));
                    
                    $this->drawing_tot_model->updatemom($update_main,$dwg_mom_id[$d]); 
                if($bom_status=='159'){ //echo "hello";
                    //exit();
                    if($this->input->post('dwg_respons_code'.($d+1)) != $this->input->post('dwg_respons'.($d+1))){ 
                        $update_main['dwg_respons']=$this->input->post('dwg_respons'.($d+1));
                    
                        $array_empcode=array
                                ('empcode'=>$this->input->post('dwg_respons'.($d+1)),
                                 'dwg_mom_id'=>$dwg_mom_id[$d]);
                        $this->drawing_tot_model->updatecftbulk($dwg_mom_id[$d],'3');
                        //print_r($array_empcode);
                        $this->drawing_tot_model->insertempcodeNtry($array_empcode);
                    }else{
                         $this->drawing_tot_model->updatecftbulk($dwg_mom_id[$d],'0');
                    }
                   
                }
                
                $array_his=array
                                ('empcode'=>$this->session->userdata("user_id"),
                                 'dwg_mom_id'=>$dwg_mom_id[$d],
                                 'status'=>4,
                                 'ecr'=>'ME Review',
                                 'doc_details'=>$this->input->post('mereview'.($d+1)));
                    $this->drawing_tot_model->insertempcodeNtry($array_his);
                //$this->drawing_tot_model->updatemom($update_main,$dwg_mom_id[$d]); double
              if($bom_status=='17'){
                $array_his = array('empcode'=>$this->input->post('dwg_respons'.($d+1)), 'dwg_mom_id'=>$dwg_mom_id[$d],
                    'status'=>0);
                    $this->drawing_tot_model->insertempcodeNtry($array_his);

                }
                if($bom_status=='160'){
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($this->input->post('dwg_respons'.($d+1)));
                        $cc='';
                        //$cc=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        $bcc='amanig@medha.com';
                        $hod=$this->drawing_tot_model->depthod($this->employeedetails->getDeptCode($this->input->post('dwg_respons'.($d+1))));
                        if(!empty($hod)){
                            $cc.=$this->employeedetails->getMailId($hod);
                        }
                        
                        $subject='';
                        $subject='CFT Details';
                        
                        $body='';
                        $body.='<html><body>';
                        $body.='<i>Dear Sir/Madam,</i><br /></br>';
                        $body.='Please find the below completed CFT point information.</br></br>';
                       
                        
                        
                        $body.='<table style="width:100%;"  border="1" cellpadding="0" cellspacing="0">
                                    <tr style="background-color: #e3e3e3;">
                                    <td align="center"><b>SL No</b></td>
                                    <td align="center"><b>HOD Remarks</b></td>
                                    <td align="center"><b>Document details</b></td>
                                    <!--<td align="center"><b>ECR Conversion</b></td>-->
                                    <td align="center"><b>Date</b></td>
                                    <td align="center"><b>Code</b></td>
                                    <td align="center">Desc</td>
                                    <td align="center">Points</td>
                                    <td align="center">Root Cause</td>
                                    <td align="center">Action/plan</td> 
                                    <td align="center">Priority</td>
                                    <td align="center">Metrics Catogery</td>
                                    <td align="center">Catogery</td>
                                    <td align="center">Target Date</td>
                                    <td align="center">Active Type</td></tr>
                                 ';
                            $getAdminListh=$this->drawing_tot_model->gettotmomedit($dwg_mom_id[$d],'4');
                            
                    foreach($getAdminListh as $dwg_arc_list)
                    {
                        $getAdminLisy=$this->drawing_tot_model->getcftdetailsstatus3($dwg_arc_list->dwg_mom_id,'11,12,13,15,16'); //to get all records under HEAD  from db
                        foreach($getAdminLisy as $getAdminLisy_list);
                        
                        $body.="<tr>
                            <td>1</td>
                            <td>".@$getAdminLisy_list->doc_details."</td>
                            <td>".$this->input->post('mereview'.($d+1))."</td>
                            <!--<td>".$this->drawing_tot_model->ecrstatus(@$getAdminLisy_list->status)."</td>-->
                            <td>".date('d-m-Y',strtotime($dwg_arc_list->timestamp))."</td>
                                <td>".$dwg_arc_list->dwg_mcode."</td>
                                <td>".$this->utilities->getShortText($dwg_arc_list->dwg_mcode)."</td>
                                <td>".$dwg_arc_list->dwg_points."</td>
                                <td>".$this->input->post('root'.($d+1))."</td>
                                <td>".$this->input->post('actn_plan'.($d+1))."</td>actn_plan1
                                <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_priority)."</td>
                                <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_metrics)."</td>
                                <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_metrics_category)."</td>
                                <td>".date('d-m-Y',strtotime($dwg_arc_list->dwg_t_date))."</td>
                                <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_status)."</td>
                            </tr>";
                    }
                    
                        
                $body.='</table><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                    if(!empty($to)){
                    $this->drawing_tot_model->sendingnewmail($mailArray);
                    }       
                unset($to,$cc,$bcc,$subject,$body);
                }

                if($bom_status=='140'){
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        $to=$this->employeedetails->getMailId($this->input->post('dwg_respons'.($d+1)));
                        $cc='';
                        $hod=$this->drawing_tot_model->depthod($this->employeedetails->getDeptCode($this->input->post('dwg_respons'.($d+1))));
                        if(!empty($hod)){
                            $cc.=$this->employeedetails->getMailId($hod);
                        }
                        
                        $subject='';
                        $subject='CFT Details';
                        $bcc='amanig@medha.com';
                        $body='';
                        $body.='<html><body>';
                        $body.='<i>Dear Sir/Madam,</i><br /></br>';
                        $body.='Please find the below Rejected CFT point information.</br></br>';
                       
                        
                        
                        $body.='<table style="width:100%;"  border="1" cellpadding="0" cellspacing="0">
                                    <tr style="background-color: #e3e3e3;">
                                    <td align="center"><b>SL No</b></td>
                                    <td><b>HOD Remarks</b></td>
                                    <td align="center"><b>Document details</b></td>
                                    <!--<td align="center"><b>ECR Conversion</b></td>-->
                                    <td align="center"><b>Date</b></td>
                                    <td align="center"><b>Code</b></td>
                                    <td align="center">Desc</td>
                                    <td align="center">Points</td>
                                    <td align="center">Root Cause</td>
                                    <td align="center">Action/plan</td> 
                                    <td align="center">Priority</td>
                                    <td align="center">Metrics Catogery</td>
                                    <td align="center">Catogery</td>
                                    <td align="center">Target Date</td>
                                    <td align="center">Active Type</td></tr>
                                 ';
                            $getAdminListh=$this->drawing_tot_model->gettotmomedit($dwg_mom_id[$d],'4');
                            
                    foreach($getAdminListh as $dwg_arc_list)
                    {
                        $getAdminLisy=$this->drawing_tot_model->getcftdetailsstatus3($dwg_arc_list->dwg_mom_id,'11,12,13,15,16'); //to get all records under HEAD  from db
                        foreach($getAdminLisy as $getAdminLisy_list);
                        
                        $body.="<tr>
                            <td>1</td>
                            <td>".$getAdminLisy_list->doc_details."</td>
                            <td>".$this->input->post('mereview'.($d+1))."</td>
                            <!--<td>".$this->drawing_tot_model->ecrstatus($getAdminLisy_list->status)."</td>-->
                            <td>".date('d-m-Y',strtotime($dwg_arc_list->timestamp))."</td>
                                <td>".$dwg_arc_list->dwg_mcode."</td>
                                <td>".$this->utilities->getShortText($dwg_arc_list->dwg_mcode)."</td>
                                <td>".$dwg_arc_list->dwg_points."</td>
                                <td>".$this->input->post('root'.($d+1))."</td>
                                <td>".$this->input->post('actn_plan'.($d+1))."</td>
                                <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_priority)."</td>
                                <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_metrics)."</td>
                                <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_metrics_category)."</td>
                                <td>".date('d-m-Y',strtotime($dwg_arc_list->dwg_t_date))."</td>
                                <td>".$this->drawing_tot_model->categoryname($dwg_arc_list->dwg_status)."</td>
                            </tr>";
                    }
                    
                        
                $body.='</table><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                    if(!empty($to)){
                    $this->drawing_tot_model->sendingnewmail($mailArray);
                    }       
                unset($to,$cc,$bcc,$subject,$body);
                }
                //$update_main=array('dwg_task_status'=>'160','mereview'=>$this->input->post('mereview'.($d+1)));
                //print_r($update_main);
                //$this->drawing_tot_model->updatemom($update_main,$dwg_mom_id); 
                }
               
           }
           redirect('inbox/drawing_tot/cfthodlist'); 
        }
        
    function bompendinglist(){
        // echo "Demo";exit;
        $data['title']="Documents updation";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="Documents updation";
        $this->load->view('title',$titleData);   
           
        $getAdminList=$this->drawing_tot_model->getbomrevertdata($this->session->userdata("user_id")); //to get all records under HEAD  from db
        // print_r($getAdminList);exit;
        $nav_tools['tr']="";$i=1;
        // print_r($getAdminList);
        
        foreach($getAdminList as $list)
        {
            $newpdf="NA";$newpdf1="NA";
            $assm_drawing=$list->assm_drawing;if(empty($assm_drawing)){ $assm_drawing="NA"; }
            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            if(!empty($list->bom_items_draft)){ $newpdf1="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->bom_items_draft."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);
            
          //print_r($list->drawing_bom_project);
          $projectname="";
          if($list->drawing_bom_project!=''){
           $projectname=$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project);
          }
         
if($list->drawing_bom_rev == '999'){
        $drawing_bom_rev = "Obsolete";

    }
    elseif($list->drawing_bom_rev != '999'){
        $drawing_bom_rev = $list->drawing_bom_rev;
    }
            $nav_tools['tr'].="<tr>
                <td  >".$i."
                <br/><a href='".base_url()."/index.php/drawing_tot/bomdraft/".$list->drawing_bom_fid."/".@$hislist->bom_status."'>Edit</a>    
                </td>
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' />
                    <a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$projectname."</td> 
                <td>".$this->drawing_tot_model->categoryname($list->type)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_items."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a></td>
                <td>".$newpdf1."</td>
                <td>".$newpdf."</td>
                <td>".$hislist->bom_comment."</td>
                <td>".$drawing_bom_rev."</td>        
                <td>".$assm_drawing."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td id='delete'><a  href='".base_url()."/index.php/drawing_tot/deleteData/".$list->drawing_bom_fid."' >Delete</a></td>
                </tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_bom_draft',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function bompendinglistfuturedate(){
        // echo "Demo";exit;
        $data['title']="Documents updation";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="Documents updation";
        $this->load->view('title',$titleData);   
           
        $getAdminList=$this->drawing_tot_model->getbomrevertdatafuture($this->session->userdata("user_id")); //to get all records under HEAD  from db
        // print_r($getAdminList);exit;
        $nav_tools['tr']="";$i=1;
        // print_r($getAdminList);
        
        foreach($getAdminList as $list)
        {
            $newpdf="NA";$newpdf1="NA";
            $assm_drawing=$list->assm_drawing;if(empty($assm_drawing)){ $assm_drawing="NA"; }
            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            if(!empty($list->bom_items_draft)){ $newpdf1="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->bom_items_draft."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);
            
          //print_r($list->drawing_bom_project);
          $projectname="";
          if($list->drawing_bom_project!=''){
           $projectname=$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project);
          }
         
if($list->drawing_bom_rev == '999'){
        $drawing_bom_rev = "Obsolete";

    }
    elseif($list->drawing_bom_rev != '999'){
        $drawing_bom_rev = $list->drawing_bom_rev;
    }
            $nav_tools['tr'].="<tr>
                <td >".$i."
                <br/><a href='".base_url()."/index.php/drawing_tot/bomdraft/".$list->drawing_bom_fid."/".@$hislist->bom_status."'>Edit</a>    
                </td>
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' />
                    <a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$projectname."</td> 
                <td>".$this->drawing_tot_model->categoryname($list->type)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_items."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a></td>
                <td>".$newpdf1."</td>
                <td>".$newpdf."</td>
                <td>".$hislist->bom_comment."</td>
                <td>".$drawing_bom_rev."</td>        
                <td>".$assm_drawing."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>-</td>    
                <!--<td id='delete'><a  href='".base_url()."/index.php/drawing_tot/deleteData/".$list->drawing_bom_fid."' >Delete</a></td>-->
                </tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_bom_draft',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function futuredocs(){
        // echo "demo";exit;
        $type=$this->uri->segment(4);
        $doc=$this->drawing_tot_model->categoryname($type);
        $data['title']="Future Date Document";;
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="Future Date Document";
        $this->load->view('title',$titleData);   
        //$nav_tools['doc']=$doc; 
        
        
        
        $getAdminList=$this->drawing_tot_model->getnoofcompleteddaysfuture(); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;
        //end of foreach loop
        // print_r($getAdminList);exit;
        
        $empnew=$this->drawing_tot_model->listemp1('1319,1320,1321');
            $dwg_empcode="<option value=''>--Select--</option>";
            foreach($empnew as $m_n)
            {
                $dwg_empcode.="<option value='".$m_n->empcode."'>".$m_n->empname."</option>";
            }
        
        foreach($getAdminList as $list)
        {
            
            $newpdf="NA";

            $bom_rev = "";
            $typesupp = "";
            $doc_no = "";

            $doc=$this->drawing_tot_model->categoryname($list->type);
            if(!empty($list->drawing_bom_finalpdf)){ $newpdf="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwn/".$list->drawing_bom_finalpdf."/".$this->drawing_tot_model->categoryname($list->type)."'>".$this->drawing_tot_model->categoryname($list->type)."</a>"; }
            
            $link="NA";
            if(!empty($list->bom_items_attachment)){
                $link="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatpnew/".$list->bom_items_attachment."/".$doc."'>".$doc."</a>";
            }
            $link3 = "NA";
            if(!empty($list->bom_items_draft)){
               $link3="<a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->bom_items_draft."/".$list->bom_items_draft."'>".$doc."</a>";
            }
            $link5 = "NA";
            if(!empty($list->drawing_bom_ecr)){
                @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);//if(!empty($list->drawing_bom_ecr)){
                $arrt=explode('-',$list->drawing_bom_ecr);
                if($ecrno=='' || ltrim($arrt[1])>29201){
                    $link5="<a target='_blank' href='".base_url()."/index.php/ecmreport/ecmrequestprint/".ltrim(@$arrt[1])."'>".$list->drawing_bom_ecr."</a>";
                }else{
                  $link5="<a target='_blank' href='http://192.168.140.5/msdpl.com_old/sap/quality_mgmt/ecrReportStatus.php?slno=".$ecrno."'>".$list->drawing_bom_ecr."</a>";
                    }
            }
            if(@$list->drawing_bom_rev == "999"){
                $bom_rev = "Obsolete";

            }
            else{
                $bom_rev = $list->drawing_bom_rev;

            }
            if(@$list->typesupp == '1'){
                $typesupp = "Yes";

            }

            if(@$list->doc_no !=""){
                    $doc_no= $list->doc_no;
            }
            $ver = "NA";
            if(@$list->drawing_bom_verifier != ""){
                $ver = $this->employeedetails->getName($list->drawing_bom_verifier);
            }
            $ver1 = "NA";
            if(@$list->drawing_bom_verifier1 != ""){
                $ver1 = $this->employeedetails->getName($list->drawing_bom_verifier1);
            }
             $typeecr = "NA";
             if(@$list->typeecr == '1'){
                $typeecr = "Yes";

            }
             if(@$list->typeecr == '2'){
                $typeecr = "No";

            }
            $typesupp = "NA";
            if($list->typesupp == '1'){
                $typesupp = "YES";

            }
            elseif ($list->typesupp == '2') {
                $typesupp = "NO";
            }
            $doc_no = "NA";
            if($list->doc_no != ""){
                $doc_no = $list->doc_no;
            }
            @$ecrno=$this->drawing_tot_model->getecrno($list->drawing_bom_ecr);
            //$ecrno="24227";
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_fid,2);
            foreach($his as $hislist);//<td>".$hislist->bom_comment."</td>
            $nav_tools['tr'].="<tr>
                <td>
                    <span id='rcolor4".$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='12'  title='Yes' onClick='getReasonBox(".$i.",12)'' name='approve".$i."' >
                    &nbsp;</span>
                    
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='11'  title='No' onClick='getReasonBox(".$i.",11)' name='approve".$i."'>
                    </span>&nbsp;     
                <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."'></textarea>
                    </td>
                <td><input type='hidden' id='drawing_bom_fid' name='drawing_bom_fid[]' value='".$list->drawing_bom_fid."' /><a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_fid."/2'>".$list->ack_no."</a></td>
                <td>".$this->drawing_tot_model->getprojectnamemultiple($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/inbox/drawing_tot/attachmentdwnatp/".$list->drawing_bom_items."/".$list->drawing_bom_items."'>".$doc."</a></td>
                <td>".$link3."</td>
                <!--<td>".$link."</td>-->
                <td>".$newpdf."</td>
                <td>".$bom_rev."</td>        
                <td>".date('d-m-Y H:i:s',strtotime($list->drawing_bom_timestamp))."</td>
                <td>".$this->employeedetails->getName($list->drawing_bom_created)."</td>        
                <td>".$ver."</td>        
                <td>".$ver1."</td>        
                <td>".$this->employeedetails->getName($list->drawing_bom_approval)."</td>        
                <td>".@$link5."</td>    
                <td>".$list->cnote."  -  ".$list->rchange."</td>
                <td>".@$typesupp."-".@$doc_no."</td>
                <td>".@$hislist->bom_comment."</td>
                <td>".date('d-m-Y',strtotime(@$list->futureDate))."</td>

              
                </tr>";
            
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_futuredates',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
    function futuredocedit(){
        
        $drawing_bom_fid=$this->input->post('drawing_bom_fid');
        //$bom_status=$this->input->post('bom_status');
        //print_r($this->input->post('drawing_bom_fid'));
        for($d=0;$d<count($drawing_bom_fid);$d++){ 
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){ 
        $approver=$this->drawing_tot_model->getbomfields($drawing_bom_fid[$d]);
        foreach($approver as $approver_list);
        
        if($bom_status=='12'){
            
             $ack_no=$this->utilities->getColMax1('ack_no','drawing_tot_bom_final','type="'.$approver_list->type.'" ',true,false);
            
            $main_array=array('drawing_bom_created'=>$this->session->userdata("user_id"),
                              'ack_no'=>$ack_no,
                              'cnote'=>$approver_list->cnote,
                              'rchange'=>$approver_list->rchange,
                              'typeecr'=>$approver_list->typeecr,
                              'drawing_bom_verifier'=>$approver_list->drawing_bom_verifier,
                              'type'=>$approver_list->type,
                              'drawing_bom_verifier1'=>$approver_list->drawing_bom_verifier1,
                              'drawing_bom_approval'=>$approver_list->drawing_bom_approval,
                              'drawing_bom_project'=>$approver_list->drawing_bom_project,
                              'drawing_bom_main_code'=>$approver_list->drawing_bom_main_code,
                              'drawing_bom_rev'=>$approver_list->drawing_bom_rev,
                              'drawing_bom_ecr'=>$approver_list->drawing_bom_ecr,
                              'drawing_bom_status'=>'12',
                              //'drawing_bom_id'=>$drawing_bom_ids,
                              'drawing_bom_items'=>$approver_list->drawing_bom_items,
                              'bom_items_draft'=>$approver_list->bom_items_draft,
                              'bom_items_attachment'=>$approver_list->bom_items_attachment,
                              'assm_drawing'=>$approver_list->assm_drawing,
                              //'futureDate'=>$approver_list->futureDate,
                              //'dateType'=>$approver_list->dateType,
                              'typesupp'=>$approver_list->typesupp,
                              'doc_no'=>$approver_list->doc_no,
                              'bomtype'=>$approver_list->bomtype,

                          );
            
            $insert=$this->drawing_tot_model->insertmainNtry($main_array);
            
            
            $bom_comment=$this->input->post('bom_comment'.($d+1));
            $history_array=array('drawing_bom_id'=>$insert,
                                 'bom_status'=>12,
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
            
            
            $history_array=array('drawing_bom_id'=>$drawing_bom_fid[$d],
                                 'bom_status'=>13,
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
            
            $update_main=array('drawing_bom_status'=>'13','timestampupdate'=>date('Y-m-d H:i:s'));
            //print_r($update_main);
            $this->drawing_tot_model->updatebomfinal($update_main,$drawing_bom_fid[$d]);
            
        }elseif($bom_status=='11'){
             $update_main=array('drawing_bom_status'=>'4','timestampupdate'=>date('Y-m-d H:i:s'),'enabledoc'=>'0');
            //print_r($update_main);
            $this->drawing_tot_model->updatebomfinal($update_main,$drawing_bom_fid[$d]);
            
            $bom_comment=$this->input->post('bom_comment'.($d+1));
            $history_array=array('drawing_bom_id'=>$drawing_bom_fid[$d],
                                 'bom_status'=>'11',
                                 'bom_type'=>'2',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
        }
       
        
        
        
            
            
            /*$ccverify="";
            if($approver_list->drawing_bom_verifier){ $ccverify.=",".$this->employeedetails->getMailId($approver_list->drawing_bom_verifier); }
            if($approver_list->drawing_bom_verifier1){ $ccverify.=",".$this->employeedetails->getMailId($approver_list->drawing_bom_verifier1); }
            
                        if($bom_status=='4'){
                        
                        $ecmno='-';if(!empty($approver_list->drawing_bom_ecr)){ $ecmno=$approver_list->drawing_bom_ecr; }    
                        
                        if($approver_list->drawing_bom_rev == '999'){$rev = "Obsolete";}
                        else{$rev = $approver_list->drawing_bom_rev;}
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        $to="documentcontrol@medha.com";
                        $cc=$this->employeedetails->getMailId($approver_list->drawing_bom_created).$ccverify;
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' Details - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Please find the below '.$this->drawing_tot_model->categoryname($approver_list->type).' Details.<br /></br>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                    <td align="center"><b>Project </b></td>
                                    <td align="center"><b>Document No</b></td>
                                    <td align="center"><b>Document Title</b></td>
                                    <td align="center"><b>ECR No</b></td><td align="center"><b>R No</b></td>
                                    <td align="center"><b>Verified By</b></td>';
                        if(!empty($approver_list->drawing_bom_verifier1)){
                        $body.='<td align="center"><b>Verified By</b></td>'; }
                        $body.='<td align="center"><b>Approved By</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectnamemultiple($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td>
                                        <td align="center">'.@$ecmno.'</td><td align="center">'.@$rev.'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier).'</td>';
                        if(!empty($approver_list->drawing_bom_verifier1)){
                        $body.='<td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier1).'</td>';    }                                       
                        $body.='<td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_approval).'</td></tr></table>';
                
                $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
                
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->drawing_tot_model->sendingnewmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                
                        }else{
                        
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        $cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' '.$this->drawing_tot_model->getStatusValue($bom_status).' - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.="Your ".$this->drawing_tot_model->categoryname($approver_list->type).' document is <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Document No</b></td>
                                    <td align="center"><b>Document Title</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectnamemultiple($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td></tr></table>';
                      
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }
                */
                
                }
        }
        //exit();
        redirect('inbox/drawing_tot/futuredocs');
        //redirect('inbox/drawing_tot/'.strtoupper($bom_comment=$this->drawing_tot_model->categoryname($approver_list->type)).'approve');
    }
    function bominputsverify(){
       
        $type=339;
        $doc=$this->drawing_tot_model->categoryname(339);
        
        $typeapprove=$this->uri->segment(4);
        $data['title']=$doc;
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']=$doc." Verification";
        $this->load->view('title',$titleData);
        $nav_tools['doc']=$doc; 
        
            $empnew=$this->drawing_tot_model->listemp(@$dept);
            $dwg_empcode="<option value=''>--Select--</option>";
            foreach($empnew as $m_n)
            {
                $dwg_empcode.="<option value='".$m_n->empcode."'>".$m_n->empname."</option>";
            }
            $empnew1=$this->drawing_tot_model->listemp(@$dept);
            $dwg_empcode1="<option value=''>--Select--</option>";
            foreach($empnew1 as $m_n)
            {
                $dwg_empcode1.="<option value='".$m_n->empcode."'>".$m_n->empname."</option>";
            }
        
        if($typeapprove=='2'){
            $bmstatus=2;$fieldname="mev1";$bmstatusrev=5;
        }elseif($typeapprove=='3'){
            $bmstatus=3;$fieldname="mev2";$bmstatusrev=6;
        }elseif($typeapprove=='1'){
            $bmstatus=5;$fieldname="me_empcode_release";
        }  
        $getAdminList=$this->drawing_tot_model->getbominputsdata(@$bmstatus,$this->session->userdata("user_id"),@$fieldname); //to get all records under HEAD  from db
        $nav_tools['tr']="";$i=1;

        foreach($getAdminList as $list)
        {
            
            $mev1="";if(!empty($list->mev1)){ $mev1=$this->employeedetails->getName(@$list->mev1); }
            $mev2="";if(!empty($list->mev2)){ $mev2=$this->employeedetails->getName(@$list->mev2); }
            
            if($bmstatus==5){
               
                $dwg_empcode=str_replace("value='".$list->mev1."'","selected value='".$list->mev1."'",$dwg_empcode);   
                $dwg_empcode1=str_replace("value='".$list->mev2."'","selected value='".$list->mev2."'",$dwg_empcode1);   
                 
                
               $newtabs="<td>"
                       . "<input type='radio' checked value='".@$typeapprove."' hidden  title='Approve' onClick='getReasonBox(".$i.",".@$typeapprove.");' name='approve".$i."' >"
                       . "<input type='file' size='6' id='drawing_tot_bom_latestattachment".$i."' name='drawing_tot_bom_latestattachment".$i."' /><br/>
                       Verification - 1 :<select id='hod3' name='hod3".$i."'>".$dwg_empcode."</select><br/>
                       Verification - 2 :<select id='hod4' name='hod4".$i."'>".$dwg_empcode1."</select></td>";
            }else{
                $newtabs="<td>
                    <span id='rcolor".@$typeapprove.$i."' style='float : left;height:25px;' class='removecolor".$i."'>
                    <input type='radio' value='".@$typeapprove."'  title='Approve' onClick='getReasonBox(".$i.",".@$typeapprove.");' name='approve".$i."' >
                    &nbsp;</span>
                    <span id='rcolor5".$i."' style='float : left;height:25px;'  class='removecolor".$i."'>
                    <input type='radio' value='".@$bmstatusrev."'  title='Revert' onClick='getReasonBox(".$i.",".@$bmstatusrev.")' name='approve".$i."'>
                    </span>&nbsp; 
                    <br><textarea style='width :105px; height:35px;' id='bom_comment".$i."' class='textareawidth' name='bom_comment".$i."' ></textarea>
                    </td>";
            }
            
            $his=$this->drawing_tot_model->gethistory($list->drawing_bom_id,1);
            foreach($his as $hislist);//<td>".$hislist->bom_comment."</td>
            $nav_tools['tr'].="<tr>"
                    .@$newtabs."<td>
                <input type='hidden' id='drawing_bom_id' name='drawing_bom_id[]' value='".$list->drawing_bom_id."' />
        <a class='fancybox fancybox.ajax' href='".base_url()."/index.php/drawing_tot/history/".$list->drawing_bom_id."/1'>".$list->drawing_bom_id."</a></td>
                <td>".$this->drawing_tot_model->getprojectname($list->drawing_bom_project)."</td> 
                <td>".$list->drawing_bom_main_code."</td>        
                <td>".$this->utilities->getShortText($list->drawing_bom_main_code)."</td>        
                <td><a href='".base_url()."/index.php/drawing_tot/attachmentdwn/".@$list->drawing_tot_bom_latestattachment."'>BOM</a></td>
                <td>".$list->bom_notes."</td>        
                <td>".$this->employeedetails->getName(@$hislist->bom_associate)."</td>        
                <td>".date('d-m-Y H:i:s',strtotime(@$hislist->timestamp))."</td>
                <td>".@$mev1."</td>        
                <td>".@$mev2."</td>        
                <td>".@$hislist->bom_comment."</td>  
                  </tr>";
            if($bmstatus==5){
                $dwg_empcode=str_replace("selected","",$dwg_empcode); 
                $dwg_empcode1=str_replace("selected","",$dwg_empcode1);
            }
            $i++;
        }
           if($this->session->userdata("user_id")!=''){
                $this->load->view('inbox/drawing_tot_inputs_bomverification',$nav_tools);
            }
            else{
                $this->load->view('error');
            } 
        $this->load->view('footer');
    }
     function bom_inputs_edit(){
       
        $drawing_bom_id=$this->input->post('drawing_bom_id');
        //$bom_status=$this->input->post('bom_status');
        //print_r($this->input->post('drawing_bom_fid'));
        for($d=0;$d<count($drawing_bom_id);$d++){ 
            $bom_status=$this->input->post('approve'.($d+1));
            if(!empty($bom_status)){ 
        $approver=$this->drawing_tot_model->getmaindata($drawing_bom_id[$d]);
        foreach($approver as $approver_list);
        
        
        
        if($bom_status==2){ $bom_status_red=2;
            $update_main=array('drawing_bom_status'=>'3');
            
            $bom_comment=$this->input->post('bom_comment'.($d+1));
            if(empty($bom_comment)){ $bom_comment="BOM Verified"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_id[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'1',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
            
        }
        elseif($bom_status==3){ $bom_status_red=3;
            $update_main=array('drawing_bom_status'=>'4');
            
            $bom_comment=$this->input->post('bom_comment'.($d+1));
            if(empty($bom_comment)){ $bom_comment="BOM Verified"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_id[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'1',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
            
        }
        elseif($bom_status==5){ $bom_status_red=2;
            $update_main=array('drawing_bom_status'=>'5');
            
            $bom_comment=$this->input->post('bom_comment'.($d+1));
            if(empty($bom_comment)){ $bom_comment="BOM Verified"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_id[$d],
                                 'bom_status'=>$bom_status,
                                 'bom_type'=>'1',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
            
        }elseif($bom_status==6){ $bom_status_red=3;
            $update_main=array('drawing_bom_status'=>'5');
            
            $bom_comment=$this->input->post('bom_comment'.($d+1));
            if(empty($bom_comment)){ $bom_comment="BOM Verified"; }
        
            $history_array=array('drawing_bom_id'=>$drawing_bom_id[$d],
                                 'bom_status'=>5,
                                 'bom_type'=>'1',
                                 'bom_associate'=>$this->session->userdata("user_id"),
                                 'bom_comment'=>$bom_comment);
            //print_r($history_array);
            $this->drawing_tot_model->inserthisNtry($history_array);
            
        }
        elseif($bom_status==1 && $_FILES['drawing_tot_bom_latestattachment'.($d+1)]['name']!=''){
           
             $bom_status_red=1;
              $hod3=$this->input->post('hod3'.($d+1));
              $hod4=$this->input->post('hod4'.($d+1));
             //exit();
             $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
             $bom_items ="drawing_tot_bom_latestattachment".($d+1);
             
             if(@$_FILES['drawing_tot_bom_latestattachment'.($d+1)]['name']!=''){
                    $config['upload_path'] = $bompath;       
                    $config['allowed_types'] = '*';
                    $config['encrypt_name'] = TRUE;
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);
                    $this->upload->do_upload($bom_items);
                    $file_data_two=$this->upload->data();
                    $finallink=$file_data_two['file_name'];
                    $file=$file_data_two['file_name'];
            }
            else{
                    $file="";
            }
             
             
             
                 if((empty($hod3) && !empty($hod4)) || (!empty($hod3) && empty($hod4))){
                 if(!empty($hod3)){ $fnl=$hod3; }
                 if(!empty($hod4)){ $fnl=$hod4; }

                 $update_main=array('drawing_bom_status'=>'3','drawing_tot_bom_latestattachment'=>@$file,'mev2'=>@$fnl);//print_r($update_main);
                 $this->drawing_tot_model->updatebom($update_main,$drawing_bom_id[$d]);

                 $history_array=array('drawing_bom_id'=>$drawing_bom_id[$d],
                                     'bom_status'=>'1',
                                     'bom_type'=>'1',
                                     'bom_associate'=>$this->session->userdata("user_id"),
                                     'bom_comment'=>'BOM For Verification');
                 //print_r($history_array);
                 $this->drawing_tot_model->inserthisNtry($history_array);
                 $delete1=1;
             }elseif(!empty($hod3) && !empty($hod4)){
                 $update_main=array('drawing_bom_status'=>'2','drawing_tot_bom_latestattachment'=>@$file,'mev1'=>$hod3,'mev2'=>$hod4);//print_r($update_main);
                 $this->drawing_tot_model->updatebom($update_main,$drawing_bom_id[$d]);

                 $history_array=array('drawing_bom_id'=>$drawing_bom_id[$d],
                                     'bom_status'=>'1',
                                     'bom_type'=>'1',
                                     'bom_associate'=>$this->session->userdata("user_id"),
                                     'bom_comment'=>'BOM For Verification');
                 //print_r($history_array);
                 $this->drawing_tot_model->inserthisNtry($history_array);
                 $delete1=1;
             }
        }
        
        
        if($bom_status !='1'){//print_r($update_main);
        $this->drawing_tot_model->updatebom($update_main,$drawing_bom_id[$d]);
        }
        
            
            if($bom_status==3){
                
                $array_bom=array('drawing_bom_timestamp'=>date('Y-m-d H:i:s'),'delete1'=>0);
                $this->drawing_tot_model->updatebomfinalref($array_bom,$drawing_bom_id[$d]);
                
                $approverb=$this->drawing_tot_model->getbomfieldsnew($drawing_bom_id[$d]);
                foreach($approverb as $approver_listb);
                $history_array=array('drawing_bom_id'=>@$approver_listb->drawing_bom_fid,
                                 'bom_status'=>'1',
                                 'bom_type'=>'2',
                                 'bom_associate'=>@$approver_listb->drawing_bom_created,
                                 'bom_comment'=>'BOM to be Released');
                //print_r($history_array);
                $this->drawing_tot_model->inserthisNtry($history_array);
            
            }
            
            
            
            
            //$ccverify="";
            //if($approver_list->drawing_bom_verifier){ $ccverify.=",".$this->employeedetails->getMailId($approver_list->drawing_bom_verifier); }
            //if($approver_list->drawing_bom_verifier1){ $ccverify.=",".$this->employeedetails->getMailId($approver_list->drawing_bom_verifier1); }
            
            /*
                        if($bom_status=='4'){
                        
                        $ecmno='-';if(!empty($approver_list->drawing_bom_ecr)){ $ecmno=$approver_list->drawing_bom_ecr; }    
                        
                        if($approver_list->drawing_bom_rev == '999'){$rev = "Obsolete";}
                        else{$rev = $approver_list->drawing_bom_rev;}
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to="documentcontrol@medha.com";
                        $cc=$this->employeedetails->getMailId($approver_list->drawing_bom_created).$ccverify;
                        //$cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' Details - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.='Please find the below '.$this->drawing_tot_model->categoryname($approver_list->type).' Details.<br /></br>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;">
                                    <td align="center"><b>Project </b></td>
                                    <td align="center"><b>Document No</b></td>
                                    <td align="center"><b>Document Title</b></td>
                                    <td align="center"><b>ECR No</b></td><td align="center"><b>R No</b></td>
                                    <td align="center"><b>Verified By</b></td>';
                        if(!empty($approver_list->drawing_bom_verifier1)){
                        $body.='<td align="center"><b>Verified By</b></td>'; }
                        $body.='<td align="center"><b>Approved By</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectnamemultiple($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td>
                                        <td align="center">'.@$ecmno.'</td><td align="center">'.@$rev.'</td>
                                        <td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier).'</td>';
                        if(!empty($approver_list->drawing_bom_verifier1)){
                        $body.='<td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_verifier1).'</td>';    }                                       
                        $body.='<td align="center">'.$this->employeedetails->getName($approver_list->drawing_bom_approval).'</td></tr></table>';
                
                $bompath=getcwd().'/application/views/attachments/DRAWING/BOM'; 
                
                        
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->drawing_tot_model->sendingnewmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                //if(!empty($f2)){ unlink($f2); }
                        }else{
                        
                        //$this->drawing_tot_model->updatemulti('1',$approver_list->drawing_bom_id);   
                            
                        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$to="srikanth_p@medha.com";   
                        //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                        //$from="srikanth_p@medha.com";   
                        $to=$this->employeedetails->getMailId($approver_list->drawing_bom_created);
                        //$cc=$from.','.$this->employeedetails->getMailId($approver_list->prs_createdby);
                        $cc='';
                        $subject='';
                        $subject=$this->drawing_tot_model->categoryname($approver_list->type).' '.$this->drawing_tot_model->getStatusValue($bom_status).' - '.$approver_list->ack_no.' - '.$approver_list->drawing_bom_main_code.' - '.$this->utilities->getShortText($approver_list->drawing_bom_main_code);
                        //$subject='PRS Details - '.$prs_ackno;
                        $bcc='';
                        //$bcc='';
                        $body='';
                        $body.='<html><body style="background-color: #F8F8FF; ">';
                        $body.='<i>Dear Associate,</i><br /></br>';
                        $body.="Your ".$this->drawing_tot_model->categoryname($approver_list->type).' document is <b>'.$this->drawing_tot_model->getStatusValue($bom_status).'</b>. Please find the comments <b>'.$bom_comment.'</b>';
                        
                        $body.='<table style="width:100%;" border="1" cellpadding="0" cellspacing="0">
                                    <tr  style="background-color: #e3e3e3;"><td align="center"><b>Project </b></td>
                                    <td align="center"><b>Document No</b></td>
                                    <td align="center"><b>Document Title</b></td></tr>
                                    <tr><td align="center">'.$this->drawing_tot_model->getprojectnamemultiple($approver_list->drawing_bom_project).'</td>
                                        <td align="center">'.$approver_list->drawing_bom_main_code.'</td>
                                        <td align="center">'.$this->utilities->getShortText($approver_list->drawing_bom_main_code).'</td></tr></table>';
                      
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
                        }
                */
                
                }
        }
        //exit();
        redirect('inbox/drawing_tot/bominputsverify/'.$bom_status_red);
        //redirect('inbox/drawing_tot/'.strtoupper($bom_comment=$this->drawing_tot_model->categoryname($approver_list->type)).'approve');
    }   
} //End of class


?>
