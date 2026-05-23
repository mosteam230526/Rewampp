<?php
/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of lom
 *
 * @author bg903916
 */
class igi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
//        $this->load->model('employeedetails',"",true);
//        $this->load->model('igi_model');
//        //$this->load->model('servicereportmodel');
//        $this->load->helper(array('form'));
//        $this->load->library('session');
//        $this->load->library('navigationmenu');
//        $this->load->library('javascript');
//        $this->load->library('pagination');
//        $this->load->library('table');
//        $this->load->library('utilities');
//        $this->load->library('dbtables');
//        $this->load->library('upload');
//        $this->load->helper('file');
          $this->load->helper('download');
          $this->load->model('employeedetails',"",true);
          $this->load->model('leavedetails',"",true);
          $this->load->model('inbox/igi_model',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
    }
    function index(){
        $data['title']="Entry";
        $data['empcode']=$this->session->userdata("user_id");;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="Entry";
        $this->load->view('title',$titleData);
        if($this->session->userdata("user_id") !='' ){
            $this->load->view('igi_request');
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }
     function get_igi_mat()
    {
        $tr_id=$this->input->post('tr_id');
        //$size=$this->input->post('size');
        $incc=$tr_id+1;
        $type="tr_add";
        $script='';
        $script.='<script>$(document).ready(function(){';
        $script.='$("#mcode'.$incc.'").blur(function(){             
                    var valu=$("#mcode'.$incc.'").val();
                        $.post("'.base_url().'index.php/igi/getMatDescUOM",
                            {"mcode":valu},
                        function(data){ 
                        if(data.desc=="error" || data.insc=="error" ){ 
                        alert("Material code already exits");
                        $("#mcode'.$incc.'").val("");
                        $("#mdesc'.$incc.'").val("");
                        $("#insc'.$incc.'").val("");    
                        }else{
            $("#mdesc'.$incc.'").val(data.desc);
            $("#insc'.$incc.'").val(data.insc); }   
                 },"json");
                });';
        //$script.='$("#existing'.$incc.'").keyup(function(){   });';
        $script.='
            $("#openmat'.$incc.'").click(function(){
                window.open("'.base_url().'index.php/igi/materialdesc/valu/mcode'.$incc.'","name","width=650,height=350,scrollbars=1");
            });';
        $script.='});</script>';
        $add_data='   <table>
            <tr colspan="2" id="currAss'.$incc.'">
            <td><input type="text" size="11" required maxlength="11" name="matnr'.$incc.'"  id="mcode'.$incc.'"  onKeyPress="return isNumerickey(event)">&nbsp;</td>
            <td>&nbsp;&nbsp;&nbsp;<input type="button"  id="openmat'.$incc.'" value=".." class="form-submit-ajax"></td>
            <td>&nbsp;&nbsp;&nbsp;<textarea readonly required  name="mdesc'.$incc.'" id="mdesc'.$incc.'" ></textarea></td>
            <td>&nbsp;&nbsp;&nbsp;<textarea readonly required  name="insc'.$incc.'" id="insc'.$incc.'" ></textarea></td>
            <td>&nbsp;&nbsp;&nbsp;<textarea required  name="reason'.$incc.'" id="reason'.$incc.'" ></textarea></td>
                </tr>
                        </table>
                        ';
        $mainpage=$script.$add_data;
        echo json_encode($mainpage);
    }
    
    function getMatDescUOM()
    {
        $mat=$this->input->post('mcode');
        $check_mcode=$this->igi_model->getmcodeno($mat);
        if(empty($check_mcode)){ 
        $desc=$this->utilities->getShortText($mat);      
        if(!empty($mat)){
        $inspectioncriteria=$this->utilities->inspectioncriteria($mat); 
        if(empty($inspectioncriteria)){ $inspectioncriteria="NA"; } }
        $array=array('desc'=>$desc,'insc'=>$inspectioncriteria);
        }else{
        $array=array('desc'=>'error','insc'=>'error');
        }
        echo json_encode($array);       
    }
    function materialdesc()
    {
        $mat['sno']=$this->uri->segment(3);
        $mat['id']=$this->uri->segment(4);
        
        $this->load->view('igimaterialpopup',$mat);
    }
    function getmaterialpop()
    {
        $nav['sno']=$this->uri->segment(3);
        $nav['id']=$this->uri->segment(4);
        $nav['query']=$this->igi_model->getMaterialDesc();
                
        $this->load->view('igimaterialpopup',$nav);
    }
    function requestentry(){ //exit();
        
            $data=array('igi_mcode'=>$this->input->post('matnr1'),
                        'igi_reason'=>$this->input->post('reason1'),
                        'dept'=>$this->employeedetails->getDeptCode($this->session->userdata("user_id")),
                        'empcode'=>$this->session->userdata("user_id")); 
           
                  $insert=$this->igi_model->insertNewNtry($data);
            redirect('igi/index/'.$insert.'/result');
    }
    function igi_list()
    {
        $data['title']="IGI LIST";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="IGI LIST";
        $this->load->view('title',$titleData);
           
        $nav_tools['tr']="";
        $lomListArr=$this->igi_model->getNtryList();
        $i=1;
        foreach($lomListArr as $lomList)
        {  
            $color="";
            $latest_status=$this->igi_model->getlatestDetails($lomList->igi_id);//print_r($latest_status);
            if(!empty($latest_status)){ 
                if($latest_status==16){
                    $color=" style=' background-color:#7FFFD4;'";
                }
                elseif($latest_status==14){
                    $color=" style=' background-color:#FFFF00;'";
                }
                elseif($latest_status==12){
                    $color=" style=' background-color:#6495ED;'";
                }
                elseif($latest_status==5){
                    $color=" style=' background-color:#FFC0CB;'";
                }
            }
            $nav_tools['tr'].="<tr >
                <td $color>".$lomList->igi_id."<br/>
                <a href='".base_url()."index.php/igi/igi_edit/".$lomList->igi_id."'>Edit</a></td>
                <td>".$this->employeedetails->getName($lomList->empcode)."</td>
                <td>".$this->employeedetails->getDept($lomList->empcode)."</td>
                <td>".$lomList->igi_mcode."</td>    
                <td>".$this->utilities->getShortText($lomList->igi_mcode)."</td>
                <td>".date('d-m-Y',  strtotime($lomList->timestamp))."<br>".date('H:i:s', strtotime($lomList->timestamp))."</td>
                </tr>";
        }
            $user_save="";$dept_save="";$disabled="";
            $auth_user=$this->utilities->user_auth(56,$this->session->userdata("user_id"),$this->employeedetails->getDeptCode($this->session->userdata("user_id")));
            $auth_dept=$this->utilities->dept_rights(56,$this->employeedetails->getDeptCode($this->session->userdata("user_id")));
            if(!empty($auth_user)){ 
            $user_save=$auth_user['save'];
            $disabled=$auth_user['disabled'];
            }
            if(!empty($auth_dept)){ 
            $dept_save=$auth_dept['save'];
            }
            if(($disabled =='0') && ($user_save=='1' || $dept_save=='1')){
                $this->load->view('igi_list',$nav_tools);
            }else{
                $this->load->view('error');
            }
       $this->load->view('footer');
    }
    function igi_edit(){ 
        $data['title']="IGI Edit";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $dept=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        
        
        
        
        $titleData['title']="IGI Edit";
        $this->load->view('title',$titleData);
        $nav_tools['tr']="";
       
        
        $igi_id=$this->uri->segment(3);
        $nav_tools['igi_id']=$igi_id;
        
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        //echo $list->igi_stage;
        $nav_tools['igi_stage']=$list->igi_stage;  
        if(!empty($list->igi_stage)){ 
            $nav_tools['stage']="<select name='stage' id='stage'>
                                    <option value='$list->igi_stage'>
                                    ".$this->igi_model->getStatusValue($list->igi_stage)."
                                    </option>
                                </select>";
            $nav_tools['status']="<select name='status' id='status'>
                                   <option value='1'>Verification</option>
                                </select>";
            $nav_tools['category']=$this->utilities->selectionBox(
                array('select_name'=>'category',
                    'select_id'=>'category',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','id'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="103"',
                    'condition'=>' and `master_type`="IGI SUB"',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>false,
                    'required'=>true));
            
        }else{
        $nav_tools['stage']=$this->utilities->selectionBox(
                array('select_name'=>'stage',
                    'select_id'=>'stage',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','id'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="102"',
                    'condition'=>' and `master_type`="IGI MAIN"',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>false));
        
        $nav_tools['status']=$this->utilities->selectionBox(
                array('select_name'=>'status',
                    'select_id'=>'status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','suffix'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="104"',
                    'condition'=>'',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'required'=>true));
        $nav_tools['category']=$this->utilities->selectionBox(
                array('select_name'=>'category',
                    'select_id'=>'category',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','id'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="103"',
                    'condition'=>' and `master_type`="IGI SUB" and `id` !="932"',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'disabled'=>false));
        }    
        
        
            $nav_tools['history']="";
            $historyArr=$this->igi_model->getHistory($igi_id,'1');
            foreach($historyArr as $historyRow)
            {
                $nav_tools['history'].="<tr>
                    <td>".date('d-m-Y H:i:s',strtotime($historyRow->timestamp))."</td>
                    <td>".$historyRow->comments."</td>
                    <td>".$this->igi_model->getStatusValue($historyRow->status)."</td>
                    <td>".$this->employeedetails->getName($historyRow->assocaite)."</td>
                    </tr>";
            }
            $getattach=$this->igi_model->getHistory($igi_id,'2');
            $nav_tools['nofiles']=count($getattach);
                $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
                if(empty($insc)){ $insc="NA";} 
            
                $nav_tools['tr'].="<tr>
                <td>".$list->igi_id."</td>        
                <td>".$list->igi_mcode."</td>
                <td>".$this->utilities->getShortText($list->igi_mcode)."</td>
                <td>".$insc."</td>    
                <td>".$list->igi_reason."</td></tr>";
            
        
//        $header='1';
//        if($header=='3'){
//            $nav_tools['status']="<select name='status' id='status'>
//            <option value='1'>Verification</option>
//            </select>";
//        }
//        else{
//        $nav_tools['status']=$this->utilities->selectionBox(
//                array('select_name'=>'status',
//                    'select_id'=>'status',
//                    'select_width'=>150,
//                    'select_size'=>3,
//                    'select_multiple'=>false,
//                   'tables'=>array(0=>'lom_status_master'),
//                    'table_fields'=>array(array('lom_status_master','sid'),
//                      array('lom_status_master','status')),
//                    'default_condition'=>'(lom_status_master.`sid`="1" or lom_status_master.`sid`="2" or lom_status_master.`sid`="3")',
//                    'condition'=>'',
//                    'order_by'=>array(array('lom_status_master','status','ASC')),
//                    'search'=>false,
//                    'search_fields'=>'',
//                    'selected_value'=>'',
//                    'debug'=>false,
//                    'required'=>true));
//        }
            $emp_list="";
            $emp_list="<option value=''>--SELECT--</option>";
            $empnew=$this->igi_model->listemp($dept);
            foreach($empnew as $m)
            {
                $emp_list.="<option value='".$m->empcode."'>".$m->empname."</option>";
            }
             $nav_tools['emp_list']=$emp_list;
            
        if($this->session->userdata("user_id") !=''){
            $this->load->view('igi_edit',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer'); 
    }
    function igi_comment(){
        //exit();
        $status=$this->input->post('status');
        $igi_id=$this->input->post('igi_id');
        $subass=$this->input->post('subass');
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        
        $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}     
            
        $global_body='';
        $global_body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Request No</b></td>
                <td align="center"><b>Material Code</b></td>
                <td align="center"><b>Material Desc</b></td>
                <td align="center"><b>Inspection Criteria</b></td>
                <td align="center"><b>Reason</b></td>
                <td align="center"><b>ME Remarks</b></td></tr>
                <tr>
                <td align="center">'.$list->igi_id.'</td>
                <td align="center">'.$list->igi_mcode.'</td>
                <td align="center">'.$this->utilities->getShortText($list->igi_mcode).'</td>
                <td align="center">'.$insc.'</td>    
                <td align="center">'.$list->igi_reason.'</td>
                <td align="center">'.$this->input->post('mecomment').'</td></tr></table>';   
        
        if($status==4){
            
        $post_array=array('igi_status'=>'4','me_user'=>$this->session->userdata("user_id"));//print_r($post_array);
        $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
        
       $insert_array=array('igi_id'=>$igi_id,
                            'status'=>'4',
                            'comments'=>$this->input->post('mecomment'),
                            'assocaite'=>$this->session->userdata("user_id"),
                            'type'=>'1'
                            );
        
       $this->igi_model->inserthistory($insert_array);
        
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to=$this->employeedetails->getMailId($list->empcode);
            
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $subject="IGI Procedure Request - ".$igi_id;
            $bcc="";
            $cc="";
            //$cc="karunajyothip@medhaindia.com";
            $body='Dear Associate,<br><br>';
            $body.="Your IGI request is already exists.<br />".$this->input->post('mecomment').$global_body;
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
        }
        
        if($status==3){
        
        $post_array=array('igi_status'=>'3','me_user'=>$this->session->userdata("user_id"));
        $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
        //print_r($post_array);
        $insert_array=array('igi_id'=>$igi_id,
                            'status'=>'3',
                            'comments'=>$this->input->post('mecomment'),
                            'assocaite'=>$this->session->userdata("user_id"),
                            'type'=>'1'    
                            );
        
       $this->igi_model->inserthistory($insert_array);
       //pritn_r($post_array); 
            $emp_ncrpty=$this->employeedetails->getMd5FromEmp($list->empcode);    
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to=$this->employeedetails->getMailId($list->empcode);
            
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $subject="IGI Procedure Request - ".$igi_id;
            $bcc="";
            $cc="";
            $click=" Please click <a href='".base_url()."index.php/igi/igi_usercomments/".$igi_id."/".$emp_ncrpty."'>here</a> to give the reply.</br>";
            $body='Dear Associate,<br><br>';
            $body.="The request you raised for IGI Request the comments are below.<br />".$this->input->post('mecomment').$global_body;
            $body.='<br>'.$click.'<br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
        }
        
        if($status==2){
            
        $post_array=array('igi_status'=>'2','me_user'=>$this->session->userdata("user_id"));//print_r($post_array);
        $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
        
       $insert_array=array('igi_id'=>$igi_id,
                            'status'=>'2',
                            'comments'=>$this->input->post('mecomment'),
                            'assocaite'=>$this->session->userdata("user_id"),
                            'type'=>'1'
                            );
        
       $this->igi_model->inserthistory($insert_array);
        
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to=$this->employeedetails->getMailId($list->empcode);
            
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $subject="IGI Procedure Request - ".$igi_id;
            $bcc="";
            $cc="";
            //$cc="karunajyothip@medhaindia.com";
            $body='Dear Associate,<br><br>';
            $body.="Your IGI request is rejected due to.<br />".$this->input->post('mecomment').$global_body;
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
        }
        
        if($status==1){
            
            $stage=$this->input->post('stage');
            $category=$this->input->post('category');
            $pid=$this->input->post('pid');
            
            if($category=='929'){
                
                $post_array=array('igi_status'=>'11','igi_stage'=>$stage,'me_user'=>$this->session->userdata("user_id"));//print_r($post_array);
                $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
                
                $insert_array=array('igi_id'=>$igi_id,
                                    'status'=>'11',
                                    'comments'=>$this->input->post('mecomment'),
                                    'assocaite'=>$this->session->userdata("user_id"),
                                    'type'=>'1'
                                    );
        
                $this->igi_model->inserthistory($insert_array);
                
                for($i=1;$i<=$subass;$i++){
                    
                    $meattach="";
                    if(@$_FILES['attachment'.$i]['name']!=''){
                            $path=getcwd().'/application/views/IGI/';
                            $config['upload_path']=$path;
                            $config['allowed_types']='*';
                            $config['max_size'] = '100000';

                            $this->load->library('upload',$config);
                            $this->upload->initialize($config);

                            $field_name = "attachment".$i;
                            $this->upload->do_upload($field_name);
                            $file_data=$this->upload->data();
                            $meattach=$file_data['file_name'];
                            
                            $insert_attach=array('igi_id'=>$igi_id,
                                                'comments'=>$meattach,
                                                'type'=>'2');
                            //print_r($insert_attach);
                            $this->igi_model->inserthistory($insert_attach);
                    }   
                }
                
                //$upload=$this->input->post('upload');
                for($j=1;$j<=count($pid);$j++){
                    
                    $meattach="";
                    if(@$_FILES['isattachment'.$j]['name']!=''){ 
                            $path=getcwd().'/application/views/IGI/';
                            $config['upload_path']=$path;
                            $config['allowed_types']='*';
                            $config['max_size'] = '100000';

                            $this->load->library('upload',$config);
                            $this->upload->initialize($config);

                            $field_name = "isattachment".$j;
                            $this->upload->do_upload($field_name);
                            $file_data=$this->upload->data();
                            $meattach=$file_data['file_name'];
                            
                            $insert_isattach=array('igi_id'=>$igi_id,
                                                   'comments'=>$meattach,
                                                   'type'=>'2');
                            //print_r($insert_isattach);
                            $this->igi_model->updatedesigndocs($insert_isattach,$igi_id,$pid[$j-1]);
                    }   
                }
                $sendto=$this->input->post('sendto');
                $array_mails=array();
                for($d=0;$d<count($sendto);$d++){
                    array_push($array_mails,$this->employeedetails->getMailId($sendto[$d]));
                }
                $mail_variables=join(',',$array_mails);
                
                $me_array=array('igi_id'=>$igi_id,
                                'status'=>'12',
                                'assocaite'=>join(',',$sendto),
                                'type'=>'1'
                               );
                //$id='1';
                $id=$this->igi_model->inserthistory($me_array);
                //exit();
                 
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            //$to=$mail_variables;
            
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            $to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $subject="IGI Procedure Request - ".$igi_id;
            $bcc="";
            $cc="";
            /*if(count($array_mails)=='1'){
                $emp_ncrpty=$this->employeedetails->getMd5FromEmp($this->input->post('sendto'));    
                $click=" Please click <a href='".base_url()."index.php/igi/igi_designer/".$igi_id."/".$id."/".$emp_ncrpty."'>here</a> to give the reply.</br>";
            }else{
                $click=" Please click <a href='".base_url()."index.php/igi/igi_designer_multi/".$igi_id."/".$id."/session'>here</a> to give the reply.</br>";
            }*/
            $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
            $body='Dear Associate,<br><br>';
            $body.="Please provide your confirmation /comments for below request.<br />".$global_body;
            //$body.=$global_body;
            $body.='<br>'.$click.'<br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
            
            }
            elseif($category=='930'){
                
                
                $post_array=array('igi_status'=>'13','igi_stage'=>$stage,'me_user'=>$this->session->userdata("user_id"));//print_r($post_array);
                $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
                
                $insert_array=array('igi_id'=>$igi_id,
                                    'status'=>'13',
                                    'comments'=>$this->input->post('mecomment'),
                                    'assocaite'=>$this->session->userdata("user_id"),
                                    'type'=>'1'
                                    );
        
                $this->igi_model->inserthistory($insert_array);
                
               for($i=1;$i<=$subass;$i++){
                    
                    $meattach="";
                    if(@$_FILES['attachment'.$i]['name']!=''){
                            $path=getcwd().'/application/views/IGI/';
                            $config['upload_path']=$path;
                            $config['allowed_types']='*';
                            $config['max_size'] = '100000';

                            $this->load->library('upload',$config);
                            $this->upload->initialize($config);

                            $field_name = "attachment".$i;
                            $this->upload->do_upload($field_name);
                            $file_data=$this->upload->data();
                            $meattach=$file_data['file_name'];
                            
                            $insert_attach=array('igi_id'=>$igi_id,
                                                'comments'=>$meattach,
                                                'active'=>'1',
                                                'type'=>'2');
                            //print_r($insert_attach);
                            $this->igi_model->inserthistory($insert_attach);
                    }
                }
                for($j=1;$j<=count($pid);$j++){
                    
                    $meattach="";
                    if(@$_FILES['isattachment'.$j]['name']!=''){ 
                            $path=getcwd().'/application/views/IGI/';
                            $config['upload_path']=$path;
                            $config['allowed_types']='*';
                            $config['max_size'] = '100000';

                            $this->load->library('upload',$config);
                            $this->upload->initialize($config);

                            $field_name = "isattachment".$j;
                            $this->upload->do_upload($field_name);
                            $file_data=$this->upload->data();
                            $meattach=$file_data['file_name'];
                            
                            $insert_isattach=array('igi_id'=>$igi_id,
                                                   'comments'=>$meattach,
                                                   'type'=>'2',
                                                   'active'=>'1');
                            //print_r($insert_isattach);
                            $this->igi_model->updatedesigndocs($insert_isattach,$igi_id,$pid[$j-1]);
                    }else{
                            $active=isset($_POST['active'.$j]) ? 1 : 0;
                            $active_sheet=array('active'=>$active);
                            //print_r($active_sheet);    
                            $this->igi_model->updatedesigndocs($active_sheet,$igi_id,$pid[$j-1]);
                    }   
                }
                
                $me_array=array('igi_id'=>$igi_id,
                                'status'=>'14',
                                'assocaite'=>$this->input->post('sendto'),
                                'type'=>'1'
                               );
            //$id="";    
            $id=$this->igi_model->inserthistory($me_array);
                
            $emp_ncrpty=$this->employeedetails->getMd5FromEmp($this->input->post('sendto'));    
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            //$to=$this->employeedetails->getMailId($this->input->post('sendto'));
            
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            $to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $subject="IGI Procedure Request - ".$igi_id;
            $bcc="";
            $cc="";
            $click=" Please click <a href='".base_url()."index.php/igi/igi_testing/".$igi_id."/".$id."/".$emp_ncrpty."'>here</a> to give the reply.</br>";
            $body='Dear Associate,<br><br>';
            $body.="Please provide your confirmation /comments for below request.<br />".$global_body;
            //$body.=$global_body;
            $body.='<br>'.$click.'<br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
            }
            elseif($category=='931'){
                
                $pid=$this->input->post('pid');
                $post_array=array('igi_status'=>'15','igi_stage'=>$stage,'me_user'=>$this->session->userdata("user_id"));//print_r($post_array);
                $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
                
                $insert_array=array('igi_id'=>$igi_id,
                                    'status'=>'15',
                                    'comments'=>$this->input->post('mecomment'),
                                    'assocaite'=>$this->session->userdata("user_id"),
                                    'type'=>'1'
                                    );
        
                $this->igi_model->inserthistory($insert_array);
                
                for($i=1;$i<=$subass;$i++){
                    
                    $meattach="";
                    if(@$_FILES['attachment'.$i]['name']!=''){
                            $path=getcwd().'/application/views/IGI/';
                            $config['upload_path']=$path;
                            $config['allowed_types']='*';
                            $config['max_size'] = '100000';

                            $this->load->library('upload',$config);
                            $this->upload->initialize($config);

                            $field_name = "attachment".$i;
                            $this->upload->do_upload($field_name);
                            $file_data=$this->upload->data();
                            $meattach=$file_data['file_name'];
                            
                            $insert_attach=array('igi_id'=>$igi_id,
                                                'comments'=>$meattach,
                                                'active'=>'1',
                                                'type'=>'2');
                            //print_r($insert_attach);
                            $this->igi_model->inserthistory($insert_attach);
                    }
                }
                for($j=1;$j<=count($pid);$j++){
                    
                    $meattach="";
                    if(@$_FILES['isattachment'.$j]['name']!=''){ 
                            $path=getcwd().'/application/views/IGI/';
                            $config['upload_path']=$path;
                            $config['allowed_types']='*';
                            $config['max_size'] = '100000';

                            $this->load->library('upload',$config);
                            $this->upload->initialize($config);

                            $field_name = "isattachment".$j;
                            $this->upload->do_upload($field_name);
                            $file_data=$this->upload->data();
                            $meattach=$file_data['file_name'];
                            
                            $insert_isattach=array('igi_id'=>$igi_id,
                                                   'comments'=>$meattach,
                                                   'type'=>'2',
                                                   'active'=>'1');
                            //print_r($insert_isattach);
                            $this->igi_model->updatedesigndocs($insert_isattach,$igi_id,$pid[$j-1]);
                    }else{
                            $active=isset($_POST['active'.$j]) ? 1 : 0;
                            $active_sheet=array('active'=>$active);
                            //print_r($active_sheet);    
                            $this->igi_model->updatedesigndocs($active_sheet,$igi_id,$pid[$j-1]);
                    }   
                }
                $me_array=array('igi_id'=>$igi_id,
                                'status'=>'16',
                                'assocaite'=>$this->input->post('sendto'),
                                'type'=>'1'
                               );
        
                $id=$this->igi_model->inserthistory($me_array);
                
               
                
            $emp_ncrpty=$this->employeedetails->getMd5FromEmp($this->input->post('sendto'));    
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            //$to=$this->employeedetails->getMailId($this->input->post('sendto'));
            
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            $to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $subject="IGI Procedure Request - ".$igi_id;
            $bcc="";
            $cc="";
            $click=" Please click <a href='".base_url()."index.php/igi/igi_me_verification/".$igi_id."/".$id."/".$emp_ncrpty."'>here</a> to give the reply.</br>";
            $body='Dear Associate,<br><br>';
            $body.="Please provide your confirmation /comments for below request.<br />".$global_body;
            //$body.=$global_body;
            $body.='<br>'.$click.'<br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            }
            elseif($category=='932' || $stage=='926'){
                
                $post_array=array('igi_status'=>'1','igi_stage'=>$stage,'me_user'=>$this->session->userdata("user_id"));//print_r($post_array);
                if($stage=='926'){
                    $post_array['igi_stage']=$stage;
                }
                //print_r($post_array);
                $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
                
                $insert_array=array('igi_id'=>$igi_id,
                                    'status'=>'1',
                                    'comments'=>$this->input->post('mecomment'),
                                    'assocaite'=>$this->session->userdata("user_id"),
                                    'type'=>'1'
                                    );
        
                $this->igi_model->inserthistory($insert_array);
                
                $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
                $to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                
                //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                //$to=$this->employeedetails->getMailId($list->empcode);
                
                $subject="IGI Procedure Request - ".$igi_id;
                $bcc="";
                $cc="";
                $body='Dear Associate,<br><br>';
                $body.="The below request is updated with suitable procedure number .<br />".$global_body;
                //$body.=$global_body;
                $body.='<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);
            }
        }
        
        redirect('igi/igi_list'); 
    }
    function igi_list_show(){
        $data['title']="Designer Page";
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="Designer Page";
        $this->load->view('title',$titleData);
            $type=$this->uri->segment(4);
            if($type=='12'){
                $form="igi_designer";
            }elseif($type=='14'){
                $form="igi_testing";
            }
            elseif($type=='16'){
                $form="igi_me_verification";
            }
            $nav_tools['tr']="";
            $historyArr=$this->igi_model->gethisDetails($type,$this->session->userdata("user_id"));
            // print_r($this->db->last_query());exit;
            $i=1;
            foreach($historyArr as $historyRow)
            {
                  $getFields_qry=$this->igi_model->getRequestno($historyRow->igi_id);
                  foreach($getFields_qry AS $list);
                  $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
                  if(empty($insc)){ $insc="NA";}
                  
                $nav_tools['tr'].="<tr>
                    <td>".$list->igi_id."<br/><a href='".base_url()."index.php/inbox/igi/".$form."/".$list->igi_id."/".$historyRow->id."'>View</a></td>
                    <td>".$list->igi_mcode."</td>
                    <td>".$this->utilities->getShortText($list->igi_mcode)."</td>
                    <td>".$insc."</td>
                    <td>".$list->igi_reason."</td>    
                    </tr>";$i++;
            }
            if($empcode !=''){
                $this->load->view('inbox/igi_common_view',$nav_tools);
            }else{
                $this->load->view('error');
            }
       $this->load->view('footer');
    }
    function igi_designer(){
        
        $data['title']="Designer Confirmation";
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="Designer Confirmation";
        $this->load->view('title',$titleData);
        //$nav_tools='';
        $igi_id=$this->uri->segment(4);
        $id=$this->uri->segment(5);
        $nav_tools['igi_id']=$igi_id;
        $nav_tools['id']=$id;
        $getFields_qry=$this->igi_model->getUnitDetails('11',$igi_id);
        foreach($getFields_qry AS $values)
        $nav_tools['mecomment']=$values->comments;   
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        $nav_tools['igi_status']=$list->igi_status;
        $nav_tools['tr']='';
        
        $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}
        
        $nav_tools['tr'].="<tr>
                <td>".$igi_id."</td>        
                <td>".$list->igi_mcode."</td>
                <td>".$this->utilities->getShortText($list->igi_mcode)."</td>
                <td>".$insc."</td> 
                <td>".$list->igi_reason."</td> 
                </tr>";
        
            $nav_tools['history']="";
            $historyArr=$this->igi_model->getHistory($igi_id,'2');
            $i=1;
            foreach($historyArr as $historyRow)
            {
                $nav_tools['history'].="<tr>
                    <td>".$i."<input type='hidden' id='pid".$i."' name='pid[]' value='$historyRow->id'/></td>
                    <td><span id='delattach".$i."'><a  href='".base_url()."/index.php/inbox/igi/attachmentdwn/".$historyRow->comments."'>
                        Attachment".$i."</a></span>
                        </td>
                    <td><span id='' onclick='deletedoc(".$i.")' style='font-size: 12px; color: red; float:right;'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='20' height='20'/></span></td>
                    </tr>";$i++;
            }
            if($empcode !=''){
                $this->load->view('inbox/igi_designer',$nav_tools);
            }else{
                $this->load->view('error');
            }
       $this->load->view('footer');
    }
    function igi_designer_comment(){
                //echo "22"; exit();
                $igi_id=$this->input->post('igi_id');
                $id=$this->input->post('id'); 
                $hod_mail_id_me=strtolower($this->igi_model->gethodmailid(1319));
                
                $post_array=array('igi_status'=>'0');//print_r($post_array);
                $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
                
                $insert_array=array('assocaite'=>$this->session->userdata("user_id"),
                                    'comments'=>$this->input->post('usercomment'),
                                    'timestamp'=>date('Y-m-d H:i:s'));
                //print_r($insert_array);
                $this->igi_model->updatedesigndocs($insert_array,$igi_id,$id);
                
                /*$igi_id=$this->input->post('igi_id');    
                $getFields_qry=$this->igi_model->getRequestno($igi_id);
                foreach($getFields_qry AS $list)
                
                    
                $post_array=array('igi_status'=>'0');//print_r($post_array);
                $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
                
                $insert_array=array('igi_id'=>$igi_id,
                                    'status'=>'12',
                                    'comments'=>$this->input->post('usercomment'),
                                    'assocaite'=>$list->empcode,
                                    'type'=>'1'
                                    );
        
                $this->igi_model->inserthistory($insert_array);*/
                
                $pid=$this->input->post('pid');
                for($i=1;$i<=count($pid);$i++){
                    
                    $meattach="";
                    if(@$_FILES['attachment'.$i]['name']!=''){
                            $path=getcwd().'/application/views/IGI/';
                            $config['upload_path']=$path;
                            $config['allowed_types']='*';
                            $config['max_size'] = '100000';

                            $this->load->library('upload',$config);
                            $this->upload->initialize($config);

                            $field_name = "attachment".$i;
                            $this->upload->do_upload($field_name);
                            $file_data=$this->upload->data();
                            $meattach=$file_data['file_name'];
                            
                            $insert_attach=array('comments'=>$meattach);
                            //print_r($insert_attach);
                            $this->igi_model->updatedesigndocs($insert_attach,$igi_id,$pid[$i-1]);
                    }   
                }
                
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        
        $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}
        
            
        $global_body='';
        $global_body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Request No</b></td>
                <td align="center"><b>Material Code</b></td>
                <td align="center"><b>Material Desc</b></td>
                <td align="center"><b>Inspection Criteria</b></td>
                <td align="center"><b>Reason</b></td>
                <td align="center"><b>ME Remarks</b></td></tr>
                <tr>
                <td align="center">'.$list->igi_id.'</td>
                <td align="center">'.$list->igi_mcode.'</td>
                <td align="center">'.$this->utilities->getShortText($list->igi_mcode).'</td>
                <td align="center">'.$insc.'</td>    
                <td align="center">'.$list->igi_reason.'</td>
                <td align="center">'.$this->input->post('usercomment').'</td></tr></table>';  
        
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            //$to=$mail_variables;
            //$cc=$this->employeedetails->getMailId($list->empcode).",".$from;
                
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            $to=$this->employeedetails->getMailId($list->me_user);
            $subject="IGI Procedure Request - ".$igi_id." - ".$list->igi_mcode;
            $bcc="";
            //$cc="";
            $ccfilter=$this->employeedetails->getMailId($list->empcode).','.$hod_mail_id_me.','.$this->utilities->getigiTeam();
            $cc=implode(',',array_unique(explode(',',$ccfilter)));
            
            $body='Dear Associate,<br><br>';
            $body.="Please provide your confirmation /comments for below request.<br />".$global_body;
            //$body.=$global_body;
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
                redirect('inbox/igi/igi_list_show/12');
    }
    function igi_testing(){
        
        $data['title']="IGI Testing Confirmation";
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="IGI Testing Confirmation";
        $this->load->view('title',$titleData);
        //$nav_tools='';
        $igi_id=$this->uri->segment(4);
        $id=$this->uri->segment(5);
        $nav_tools['igi_id']=$igi_id;
        $nav_tools['id']=$id;
        $getFields_qry=$this->igi_model->getUnitDetails('13',$igi_id);
        foreach($getFields_qry AS $values)
        $nav_tools['mecomment']=$values->comments;   
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        $nav_tools['igi_status']=$list->igi_status;
        $nav_tools['tr']='';
        
        $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}
        
        $nav_tools['tr'].="<tr>
                <td>".$igi_id."</td>        
                <td>".$list->igi_mcode."</td>
                <td>".$this->utilities->getShortText($list->igi_mcode)."</td>
                <td>".$insc."</td>    
                <td>".$list->igi_reason."</td> 
                </tr>";
        
            $nav_tools['history']="";
            $historyArr=$this->igi_model->activeHistory($igi_id,'2','1');
            if(empty($historyArr)){ $historyArr=$this->igi_model->activeHistory($igi_id,'2','0'); }
            $i=1;
            foreach($historyArr as $historyRow)
            {
                $nav_tools['history'].="<tr>
                    <td>".$i."<input type='hidden' id='pid".$i."' name='pid[]' value='$historyRow->id'/></td>
                    <td><span id='delattach".$i."'><a  href='".base_url()."/index.php/inbox/igi/attachmentdwn/".$historyRow->comments."'>
                        Attachment".$i."</a></span>
                        </td>
                    <!--<td><span id='' onclick='deletedoc(".$i.")' style='font-size: 12px; color: red; float:right;'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='20' height='20'/></span></td>-->
                    </tr>";$i++;
            }
            $designArr=$this->igi_model->testinglist(8); 
            $igi_ass="<option value=''></option>";
            foreach($designArr as $design){
                $igi_ass.="<option value='".$design->empcode."'>".$this->employeedetails->getName($design->empcode)."</option>";
            }
            $nav_tools['igi_ass']=$igi_ass;
            if($empcode !=''){
                $this->load->view('inbox/igi_testing',$nav_tools);
            }else{
                $this->load->view('error');
            }
            
            
       $this->load->view('footer');
    }
    function igi_testing_comment(){
                //exit();
                $igi_id=$this->input->post('igi_id');
                $id=$this->input->post('id'); 
                if(@$this->input->post('igi_des_sts')==1){
                $hod_mail_id_me=strtolower($this->igi_model->gethodmailid(1319));
                
                $post_array=array('igi_status'=>'0');//print_r($post_array);
                $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
                
                $insert_array=array('comments'=>$this->input->post('usercomment'),
                                    'timestamp'=>date('Y-m-d H:i:s'));
        
                $this->igi_model->updatedesigndocs($insert_array,$igi_id,$id);
                
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        
        $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}
        
            
        $global_body='';
        $global_body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Request No</b></td>
                <td align="center"><b>Material Code</b></td>
                <td align="center"><b>Material Desc</b></td>
                <td align="center"><b>Inspection Criteria</b></td>
                <td align="center"><b>Reason</b></td>
                <td align="center"><b>ME Remarks</b></td></tr>
                <tr>
                <td align="center">'.$list->igi_id.'</td>
                <td align="center">'.$list->igi_mcode.'</td>
                <td align="center">'.$this->utilities->getShortText($list->igi_mcode).'</td>
                <td align="center">'.$insc.'</td>    
                <td align="center">'.$list->igi_reason.'</td>
                <td align="center">'.$this->input->post('usercomment').'</td></tr></table>';  
        
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            //$to=$mail_variables;
            //$cc=$this->employeedetails->getMailId($list->empcode).",".$from;
                
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            $to=$this->employeedetails->getMailId($list->me_user);
            $subject="IGI Procedure Request - ".$igi_id." - ".$list->igi_mcode;
            $bcc="";
            //$cc="";
            $ccfilter=$this->employeedetails->getMailId($list->empcode).','.$hod_mail_id_me.','.$this->utilities->getigiTeam();
            $cc=implode(',',array_unique(explode(',',$ccfilter)));
            
            $body='Dear Associate,<br><br>';
            $body.="Please provide your confirmation /comments for below request.<br />".$global_body;
            //$body.=$global_body;
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
                }else if(@$this->input->post('igi_des_sts')==2){
                    $insert_array=array('comments'=>$this->input->post('usercomment'),
                                    'timestamp'=>date('Y-m-d H:i:s'));
        
                $this->igi_model->updatedesigndocs($insert_array,$igi_id,$id);
                
                   $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
                
                $insert_array=array('comments'=>$this->input->post('mecomment'),
                                    'timestamp'=>date('Y-m-d H:i:s'));
                $this->igi_model->updatedesigndocs($insert_array,$igi_id,$id);
                $sendto_id=$this->input->post('sendto');
                $me_array=array('igi_id'=>$igi_id,
                                'status'=>'14',
                                'assocaite'=>$sendto_id,
                                'type'=>'1'
                               );
                $id=$this->igi_model->inserthistory($me_array);
                $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to=$this->employeedetails->getMailId($sendto_id);
            $hod_mail_id_me=strtolower($this->igi_model->gethodmailid(1319));
        $hod_mail_id_igi=strtolower($this->igi_model->gethodmailid(1102));
        $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}    
        $global_body='<br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Request No</b></td>
                <td align="center"><b>Material Code</b></td>
                <td align="center"><b>Material Desc</b></td>
                <td align="center"><b>Inspection Criteria</b></td>
                <td align="center"><b>Reason</b></td>
                <td align="center"><b>ME Remarks</b></td></tr>
                <tr>
                <td align="center">'.$list->igi_id.'</td>
                <td align="center">'.$list->igi_mcode.'</td>
                <td align="center">'.$this->utilities->getShortText($list->igi_mcode).'</td>
                <td align="center">'.$insc.'</td>    
                <td align="center">'.$list->igi_reason.'</td>
                <td align="center">'.$this->input->post('mecomment').'</td></tr></table>';   
            //$cc=$this->employeedetails->getMailId($list->empcode).",".$from.','.$this->employeedetails->getMailId(902128);
            $ccfilter=$this->employeedetails->getMailId($list->empcode).",".$from.','.$hod_mail_id_me.','.$hod_mail_id_igi.','.$this->utilities->getigiTeam();
            $cc=implode(',',array_unique(explode(',',$ccfilter)));
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $subject="IGI Procedure Request - ".$igi_id." - ".$list->igi_mcode;
            $bcc="";
            //$cc="";
            
            $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
            //$click=" Please click <a href='".base_url()."index.php/igi/igi_testing/".$igi_id."/".$id."/".$emp_ncrpty."'>here</a> to give the reply.</br>";
            $body='Dear Associate,<br><br>';
            $body.="Please provide your confirmation /comments for below request.<br />".$global_body;
            //$body.=$global_body;
            $body.='<br>'.$click.'<br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
                }
                redirect('inbox/igi/igi_list_show/14');
    }
    function igi_me_verification(){
        
        $data['title']="IGI Verification";
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="IGI Verification";
        $this->load->view('title',$titleData);
        //$nav_tools='';
        $igi_id=$this->uri->segment(4);
        $id=$this->uri->segment(5);
        $nav_tools['igi_id']=$igi_id;
        $nav_tools['id']=$id;
        $getFields_qry=$this->igi_model->getUnitDetails('15',$igi_id);
        foreach($getFields_qry AS $values)
        $nav_tools['mecomment']=$values->comments;   
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        $nav_tools['igi_status']=$list->igi_status;
        $nav_tools['tr']='';
        
        $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}
        
        $nav_tools['tr'].="<tr>
                <td>".$igi_id."</td>        
                <td>".$list->igi_mcode."</td>
                <td>".$this->utilities->getShortText($list->igi_mcode)."</td>
                <td>".$insc."</td>
                <td>".$list->igi_reason."</td> 
                </tr>";
        
            $nav_tools['history']="";
            $historyArr=$this->igi_model->activeHistory($igi_id,'2','1');
            if(empty($historyArr)){ $historyArr=$this->igi_model->activeHistory($igi_id,'2','0'); }
            $i=1;
            foreach($historyArr as $historyRow)
            {
                $nav_tools['history'].="<tr>
                    <td>".$i."<input type='hidden' id='pid".$i."' name='pid[]' value='$historyRow->id'/></td>
                    <td><span id='delattach".$i."'><a  href='".base_url()."/index.php/inbox/igi/attachmentdwn/".$historyRow->comments."'>
                        Attachment".$i."</a></span>
                        </td>
                    <!--<td><span id='' onclick='deletedoc(".$i.")' style='font-size: 12px; color: red; float:right;'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='20' height='20'/></span></td>-->
                    </tr>";$i++;
            }
            if($empcode !=''){
                $this->load->view('inbox/igi_me_verification',$nav_tools);
            }else{
                $this->load->view('error');
            }
       $this->load->view('footer');
    }
    function igi_me_verification_comment(){
                //exit();
                $igi_id=$this->input->post('igi_id');
                $id=$this->input->post('id'); 
                $hod_mail_id_me=strtolower($this->igi_model->gethodmailid(1319));
                
                $post_array=array('igi_status'=>'0');//print_r($post_array);
                $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
                
                $insert_array=array('comments'=>$this->input->post('usercomment'),
                                    'timestamp'=>date('Y-m-d H:i:s'));
        
                $this->igi_model->updatedesigndocs($insert_array,$igi_id,$id);
                
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        
        $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}
        
            
        $global_body='';
        $global_body.='<br /><table border="1" cellpadding="0" cellspacing="0">
                <tr style="background-color: #e3e3e3;">
                <td align="center"><b>Request No</b></td>
                <td align="center"><b>Material Code</b></td>
                <td align="center"><b>Material Desc</b></td>
                <td align="center"><b>Inspection Criteria</b></td>
                <td align="center"><b>Reason</b></td>
                <td align="center"><b>ME Remarks</b></td></tr>
                <tr>
                <td align="center">'.$list->igi_id.'</td>
                <td align="center">'.$list->igi_mcode.'</td>
                <td align="center">'.$this->utilities->getShortText($list->igi_mcode).'</td>
                <td align="center">'.$insc.'</td>    
                <td align="center">'.$list->igi_reason.'</td>
                <td align="center">'.$this->input->post('usercomment').'</td></tr></table>';  
        
            //$from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            //$to=$mail_variables;
            //$cc=$this->employeedetails->getMailId($list->empcode).",".$from;
                
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));   
            $to=$this->employeedetails->getMailId($list->me_user);
            $subject="IGI Procedure Request - ".$igi_id." - ".$list->igi_mcode;
            $bcc="";
            //$cc="";
            $ccfilter=$this->employeedetails->getMailId($list->empcode).','.$hod_mail_id_me.','.$this->utilities->getigiTeam();
            $cc=implode(',',array_unique(explode(',',$ccfilter)));
            
            $body='Dear Associate,<br><br>';
            $body.="Please provide your confirmation /comments for below request.<br />".$global_body;
            //$body.=$global_body;
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
                redirect('inbox/igi/igi_list_show/16');
    }
    function igi_usercomments(){
        
        $data['title']="IGI User Confirmation";
        $empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(4));
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="IGI User Confirmation";
        $this->load->view('title',$titleData);
        //$nav_tools='';
        $igi_id=$this->uri->segment(3);
        $nav_tools['igi_id']=$igi_id;
        $getFields_qry=$this->igi_model->getUnitDetails('3',$igi_id);
        foreach($getFields_qry AS $values)
        $nav_tools['mecomment']=$values->comments;   
        $getFields_qry=$this->igi_model->getRequestno($igi_id);
        foreach($getFields_qry AS $list)
        $nav_tools['empcode']=$list->empcode;
        $nav_tools['igi_status']=$list->igi_status;
        
         $insc=$this->utilities->inspectioncriteria($list->igi_mcode);
        if(empty($insc)){ $insc="NA";}
        
        
        $nav_tools['tr']='';
        $nav_tools['tr'].="<tr>
                <td>".$igi_id."</td>        
                <td>".$list->igi_mcode."</td>
                <td>".$this->utilities->getShortText($list->igi_mcode)."</td>
                <td>".$insc."</td>     
                <td>".$list->igi_reason."</td> 
                </tr>";
            if($empcode !=''){
                $this->load->view('igi_usercomments',$nav_tools);
            }else{
                $this->load->view('error');
            }
       $this->load->view('footer');
    }
    function igi_user_comment(){
        
        $igi_id=$this->input->post('igi_id');
        
        $post_array=array('igi_status'=>'0');
        $getFields_qry=$this->igi_model->updateconfirmation($post_array,$igi_id);
        
        $insert_array=array('igi_id'=>$igi_id,
                            'status'=>'5',
                            'comments'=>$this->input->post('usercomment'),
                            'assocaite'=>$this->input->post("empcode"),
                            'type'=>'1'
                            );
        
       $this->igi_model->inserthistory($insert_array);
       redirect(base_url());
    }
    function getpostdata()
    {
        //$igi_id=20;
        $igi_id=$this->input->post('Jarrval');
        $ctype=$this->input->post('ctype');
        $tr="";
            $historyArr=$this->igi_model->getHistory($igi_id,'2');
            $i=1;
            if(!empty($historyArr)){
                    foreach($historyArr as $historyRow)
                    {
                        $tr.="<tr>
                            <td>".$i."<input type='hidden' id='pid".$i."' name='pid[]' value='$historyRow->id'/>
                                      <input type='checkbox' id='active".$i."' name='active".$i."' value=''/>
                            </td>
                            <td><span id='delattach".$i."'><a  href='".base_url()."/index.php/igi/attachmentdwn/".$historyRow->comments."'>$historyRow->comments</a></span></td>
                            <td><span id='' onclick='deletedoc(".$i.")' style='font-size: 12px; color: red; float:right;'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='20' height='20'/></span></td>
                            </tr>";$i++;
                    }
            }
            $p=$i-1;
         $tr.="<tr style='display:none;'><td colspan='3'><input type='hidden' id='line_count' name='line_count[]' value='$p'/></td></tr>";   
       if($ctype=='929'){
           $designArr=$this->igi_model->ecrdesigner(); 
       }
       elseif($ctype=='930'){
           $designArr=$this->igi_model->testinglist(8); 
       }
       elseif($ctype=='931'){
           $designArr=$this->igi_model->testinglist(7); 
       }
       //testinglist
       $design_team="";
       $design_team="<option value=''>--SELECT--</option>";
       foreach($designArr as $designArr_list){
            $design_team.="<option value='".$designArr_list->empcode."'>".$this->employeedetails->getName($designArr_list->empcode)."</option>";
       }
       
         $arr=array('tr'=>@$tr,'designArr'=>@$design_team);
         echo json_encode($arr);return;  
    }
    function getdata()
    {
        $igi_id=$this->uri->segment(3);
        $tr="";
            $historyArr=$this->igi_model->getHistory($igi_id,'2');
            $i=1;
            if(!empty($historyArr)){
                    foreach($historyArr as $historyRow)
                    {
                        $tr.="<tr>
                            <td>".$i."
                                <input type='hidden' id='pid".$i."' name='pid[]' value='$historyRow->id'/>
                                <input type='checkbox' id='active".$i."' name='active".$i."' value=''/>
                            </td>
                            <td><span id='delattach".$i."'><a  href='".base_url()."/index.php/igi/attachmentdwn/".$historyRow->comments."'>
                                Attachment".$i."</a></span>
                               <span id='' onclick='deletedoc(".$i.")' style='font-size: 12px; color: red; float:right;'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='20' height='20'/></span> </td>
                            <!--<td><span id='' onclick='deletedoc(".$i.")' style='font-size: 12px; color: red; float:right;'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='20' height='20'/></span></td>-->
                            </tr>";$i++;
                    }
            }
            else{
            $tr.="<tr>
                    <td>1</td>
                    <td><input type='file' id='attachment1' name='attachment1' /></td>    
              </tr>
              <tr>
                    <td>2</td>
                    <td><input type='file' id='attachment2' name='attachment2' /></td>    
              </tr>";
            }
            if($i=='2'){
                $tr.="<tr>
                    <td>2</td>
                    <td><input type='file' id='attachment2' name='attachment2' /></td>    
              </tr>";
            }
        echo $tr;
    }
    function getdata1()
    {
        $igi_id=$this->uri->segment(3);
        $tr="";
            $historyArr=$this->igi_model->getHistory($igi_id,'2');
            $i=1;
            if(!empty($historyArr)){
                    foreach($historyArr as $historyRow)
                    {
                        $tr.="<tr>
                            <td>".$i."
                                <input type='hidden' id='pid".$i."' name='pid[]' value='$historyRow->id'/>
                                <input type='checkbox' id='active".$i."' name='active".$i."' value=''/>
                            </td>
                            <td><span id='delattach".$i."'><a  href='".base_url()."/index.php/igi/attachmentdwn/".$historyRow->comments."'>
                                Attachment".$i."</a></span>
                               <span id='' onclick='deletedoc(".$i.")' style='font-size: 12px; color: red; float:right;'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='20' height='20'/></span> </td>
                            <!--<td><span id='' onclick='deletedoc(".$i.")' style='font-size: 12px; color: red; float:right;'>&nbsp;&nbsp;&nbsp;&nbsp;<img src='".base_url()."/public/images/onebit_33.png' class='cursor_pointer'  width='20' height='20'/></span></td>-->
                            </tr>";$i++;
                    }
            }
            else{
            $tr.="<tr>
                    <td>1</td>
                    <td><input type='file' id='attachment1' name='attachment1' /></td>    
              </tr>
              <tr>
                    <td>2</td>
                    <td><input type='file' id='attachment2' name='attachment2' /></td>    
              </tr>";
            }
            if($i=='2'){
                $tr.="<tr>
                    <td>2</td>
                    <td><input type='file' id='attachment2' name='attachment2' /></td>    
              </tr>";
            }
        echo $tr;
    }
    function attachmentdwn()
    {
        $file=$this->uri->segment(4);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/IGI/'.$file);
        force_download($file,$path);
    }
    function igireports(){
        
        $data['title']="Lom Report";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        
        $titleData['title']="Lom Report";
        $this->load->view('title',$titleData);
        
        $nav_tools['tr']="";
        
        $nav_tools['stage']=$this->utilities->selectionBox(
                array('select_name'=>'stage',
                    'select_id'=>'stage',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','id'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="102"',
                    'condition'=>' and `master_type`="IGI MAIN"',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('stage'),
                    'debug'=>false,
                    'disabled'=>false));
        
        $nav_tools['status']=$this->utilities->selectionBox(
                array('select_name'=>'status',
                    'select_id'=>'status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','suffix'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="104"',
                    'condition'=>'',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('status'),
                    'debug'=>false));
        $nav_tools['category']=$this->utilities->selectionBox(
                array('select_name'=>'category',
                    'select_id'=>'category',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                    'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','suffix'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="103"',
                    'condition'=>' and `master_type`="IGI SUB" and `id` !="932"',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$this->input->post('category'),
                    'debug'=>false,
                    'disabled'=>false));
        
        $auth=0;
           $nav_tools['empcode']=$this->input->post('emp_code');
           $nav_tools['mcode']=$this->input->post('mcode');
           $nav_tools['igi_id']=$this->input->post('igi_id');
           $nav_tools['me_user']=$this->input->post('me_user');
           if($this->input->post('fromdate')!=''){
            $nav_tools['fromdate']=  $this->utilities->getDateTextField('fromdate',$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-"));
           }else{
            $nav_tools['fromdate']=  $this->utilities->getDateTextField('fromdate','');
           }
           if($this->input->post('todate')!=''){
            $nav_tools['todate']=  $this->utilities->getDateTextField('todate',$this->utilities->getDateFormat($this->input->post('todate'),"-","-"));
           }else{
            $nav_tools['todate']=  $this->utilities->getDateTextField('todate','');
           }
           
        $records=10;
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
        
           $getAdminList=$this->igi_model->getreport($records,$limit);
           
        $i=1;
        foreach($getAdminList as $lomList)
        { 
          $latest_comments='-';
          $latest_comments=$this->igi_model->getlatestcomments($lomList->igi_id);//echo $latest_comments;
              
           
          $nav_tools['tr'].="<tr>
                <td>".$lomList->igi_id."<br />
                    <!--<a class='fancybox fancybox.ajax' href='".base_url()."/index.php/
                        lom_material_change/mmcrhistory/".$lomList->igi_id."'>History</a>--></td>
                <td>".date('d-m-Y H:i:s',strtotime($lomList->timestamp))."</td>
                <td>".$this->employeedetails->getName($lomList->empcode)."</td>
                <td>".$this->employeedetails->getName($lomList->me_user)."</td>    
                <td>".$this->igi_model->getStatusValue($lomList->igi_status)."</td>
                <td>".$this->igi_model->getStatusValue($lomList->igi_stage)."</td>
                <td>".$lomList->igi_mcode."</td>
                <td>".$this->utilities->getShortText($lomList->igi_mcode)."</td>
                <td>".$lomList->igi_reason."</td>
                <td>".$latest_comments."</td> 
                </tr>";
            
            $i++;
        }
        
        $nav_tools['limit']=$limit;
        $tot=$this->igi_model->record_count('igi_ntry');
        $nav_tools['tot']=$this->igi_model->record_count('igi_ntry');                             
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
        
        $getcode=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if($this->session->userdata("user_id") !=''){
            $this->load->view('igi_report',$nav_tools);
        }else{
            $this->load->view('error');
        }
      $this->load->view('footer');
    }
}
?>