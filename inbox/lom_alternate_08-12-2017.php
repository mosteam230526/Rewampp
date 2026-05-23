<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class lom_alternate extends CI_Controller {
/**
 * ark Admin Panel for Codeigniter
 * Author: Abhishek R. Kaushik
 * downloaded from http://devzone.co.in
 *
 */
    public function __construct() {
        parent::__construct();

          $this->load->model('employeedetails',"",true);
          $this->load->model('leavedetails',"",true);
          $this->load->model('inbox/lom_alternate_model',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
//         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    

     function hodlist(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        
    $role=$this->employeedetails->getAssRole($empcode); $role="HOD";
//if($role=="HOD" || $role=="HEAD" || $role=="MD" || $role=="DR" || $role=="CHAIRMAN"){ 
         
           $getAdminList=$this->lom_alternate_model->gethodlist($empcode); //to get all records under HOD  from db
           $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $list)
        {   
            $nav_tools['tr'].="<tr>
                <td><input type='hidden' id='isreject".$i."' name='isreject".$i."' value='0' />
                    <input type='hidden' id='reqid' name='reqid[]' value='".$list->reqid."' />
                    <input type='hidden' id='unit_no' name='unit_no[]' value='".$list->unit_no."' />
                    $list->unit_no<br />
                    <a href='".base_url()."index.php/inbox/lom_alternate/lom_mmau_hodview/".$list->reqid."/".$emp_ncrpty."'>View</a></td>        
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                <td><input type='radio' id='approve".$i."' name='approve".$i."' onchange='oncheck1(".$i.")' /><label>Approved</label><br />
                    <input type='radio' id='reject".$i."'  name='approve".$i."' onchange='oncheck2(".$i.")'/><label>Reject</label>
                   <span style='display: none' id='spanshow".$i."' name='spanshow' ><textarea id='remarks".$i."' name='remarks[]' ></textarea></span></td>
                       
                </tr>";
            
            $i++;
        } 
        if($role=="HOD" || $role=="HEAD" || $role=="MD" || $role=="DR" || $role=="CHAIRMAN"){
            $this->load->view('inbox/lom_masterhodlist',$nav_tools);
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
}
function lom_mmau_hodview(){
        $data['title']="LOM LIST";
        $empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(5));
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        $nav_tools['tr']="";
        $nav_tools['empcode']=$empcode;//storage
        $nav_tools['empname']=$this->employeedetails->getName($empcode);
        $nav_tools['empdept']=$this->employeedetails->getDept($empcode);
        
        $reqid=$this->uri->segment(4);
        $getFields_qry=$this->lom_alternate_model->getrequest($reqid);
        foreach($getFields_qry as $list)
        
        
        //$nav_tools['mat']='<table style="text-align:  center;" width="100%"  border="1"  cellpadding="0" cellspacing="0" ><tr><th>Material code</th><th>Material Desc</th><th>Category</th></tr><tr><td>'.$list->mcode.'</td><td>'.$this->utilities->getShortText($list->mcode).'</td><td>'.$this->lom_material_model->getSelectionValue($list->category).'</td></tr></table>';        
        $nav_tools['encp']=$this->uri->segment(5);
        $nav_tools['mcode']=$list->mcode;
        $nav_tools['mdesc']=$this->utilities->getShortText($list->mcode);
        $nav_tools['category']=$this->lom_alternate_model->getSelectionValue($list->category);
        $nav_tools['alt_part']=$list->alt_part;
        $nav_tools['alt_make']=$list->alt_make;
        $nav_tools['refmail']=$list->refmail;
        
        $nav_tools['reqid']=$reqid;
        $nav_tools['unit_no']=$list->unit_no;
        $nav_tools['hod']=$list->hod;
        
        
        $maintable=$this->lom_alternate_model->getlivelist($reqid);
        $k=1;$comparisionsheet="";
        $extraarray=array();//print_r($maintable);
        foreach($maintable as $maintr){
            $ref_id=$maintr->ref_id;
            	if(!empty($maintr->field_id)){ $feild=$this->lom_alternate_model->getalternatefields($maintr->field_id);}else{ $feild=$maintr->field_name; }
                if($maintr->field_id=='20'){ if(!empty($maintr->ext)){ $ext="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>"; }else{ $ext="-";} }
                elseif($maintr->field_id=='21'){ $ext="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>"; }
                elseif($maintr->field_id=='22'){ if($maintr->ext=='0'){ $ext="NO"; }else{ $ext="YES";} }
                elseif($maintr->field_id>='23' && $maintr->field_id<'33'){ $extraarray[$maintr->field_id]=$maintr->ext; }
                elseif($maintr->field_id=='33'){ $compatibleatta="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>"; }
                elseif($maintr->field_id=='39'){  $meattach="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>";  }
                else{ $ext=$maintr->ext;}
                if(($maintr->field_id<'23' ||  $maintr->field_id>'33') && $maintr->field_id !='39'){
                $nav_tools['tr'].="<tr>
                    <td>".$k."</td>
                    <td>".$feild."</td>
                    <td>".$ext."</td>
                    <td>".$maintr->alt."</td>        
                </tr>";
            $k++;
                }
        }
        //print_r($extraarray);
        //$nav_tools['meattach']=$meattach;
        $nav_tools['testplan']=$extraarray['23'];
        $nav_tools['trails']=$extraarray['24'];
        $nav_tools['production_i']=$extraarray['25'];
        $nav_tools['specified']=$extraarray['26'];
        $nav_tools['approvalsug']=$extraarray['27'];
        $nav_tools['trailstext']=$extraarray['28'];
        $nav_tools['compatible']=$extraarray['29'];
        $nav_tools['compatibletext']=$extraarray['30'];
        $nav_tools['phycompatible']=$extraarray['31'];
        $nav_tools['phycompatibletext']=$extraarray['32'];
        $nav_tools['compatibleatta']=$compatibleatta;
        
        $lom_changes=$this->lom_alternate_model->getlomsub($reqid);
        $l=1;
        $nav_tools['tr_sub']='';
        foreach($lom_changes As $lom_changes_list){
                
            $nav_tools['tr_sub'].="<tr><br >
                    <td style='width:10%;'>".$l."</td>
                    <td style='width:25%;'>".$lom_changes_list->exitsingpart."</td>
                    <td style='width:25%;'>".$lom_changes_list->exitsingmake."</td>
                </tr>";$l++;
        }
       
       
        if($empcode !=''){
            $this->load->view('inbox/lom_mmau_hodview',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer'); 
    }
function approval(){ //echo 'hello';exit();
        //getting post values 
        $reqid=$this->input->post('reqid');
        $unit_no=$this->input->post('unit_no');
        $remarks=$this->input->post('remarks');
       
        
        //print_r($slno);
        for($i=1;$i<=count($reqid);$i++){ 
            //$list=$this->lommodel->getNtryDetails($reqid[$i-1]);//print_r($list);
            //$createdby=$list['createdby'];
            //$hod=$list['hod'];
            $getFields_qry=$this->lom_alternate_model->getrequest($reqid[$i-1]);
            foreach($getFields_qry as $list)
                
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==0){ 
            $array_update=array('hodapproved'=>1,'date'=>date('Y-m-d H:i:s')); //echo $reqid[$i-1];//print_r($array_update);
            $getpartList=$this->lom_alternate_model->hodupdate($array_update,$reqid[$i-1]);
            $insert_array=array('reqid'=>$reqid[$i-1],
                                'status'=>'A',
                                'comments'=>'Hod Approved',
                                'assocaite'=>$this->input->post('hod'),
                                'date'=>date('Y-m-d')
                            );
            //print_r($insert_array);
            $this->lom_alternate_model->inserthistory($insert_array);
            
            $from=$this->employeedetails->getMailId($list->hod);
            $to=$this->employeedetails->getMailId($list->empcode);
        
        
            //$from="srikanth_p@medhaindia.com";   
            //$to="srikanth_p@medhaindia.com";
            $subject="Material Master Alternate Part Updation Request Is Approved - ".$unit_no[$i-1];
            $bcc='srikanth_p@medhaindia.com';
            $cc="mealternatepart@medhaindia.com";
            //$cc="karunajyothip@medhaindia.com";
            $body='Dear Associate,<br><br>';
            $body.="Your material master alternate part updation request is approved and released to material master team";
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($list->hod).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            //$this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            }
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==1){ 
                
               
                
            $post_update=array('hodapproved'=>'R');//print_r($post_update);
            $getpartList=$this->lom_alternate_model->hodupdate($post_update,$reqid[$i-1]);
            
            $insert_array=array('reqid'=>$reqid[$i-1],
                                'status'=>'R',
                                'comments'=>$remarks[$i-1],
                                'assocaite'=>$this->input->post('hod'),
                                'date'=>date('Y-m-d')
                            );
            //print_r($insert_array);
            $this->lom_alternate_model->inserthistory($insert_array);
        
            $from=$this->employeedetails->getMailId($list->hod);
            $to=$this->employeedetails->getMailId($list->empcode);
        
        
            //$from="srikanth_p@medhaindia.com";   
            //$to="srikanth_p@medhaindia.com";
            $subject="Material Master Alternate Part Updation Request Is Rejected - ".$unit_no[$i-1];
            $bcc='';
            $cc="";
            //$cc="karunajyothip@medhaindia.com";
            $body='Dear Associate,<br><br>';
            $body.="Your new material code request is rejected <br />".$remarks[$i-1];
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($list->hod).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            }
        }
       redirect('inbox/lom_alternate/hodlist');
    }
    function mmar_designer_dashboard_list(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        
           $getAdminList=$this->lom_alternate_model->getdesignerlist($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no<br />
                    <a href='".base_url()."index.php/inbox/lom_alternate/mmar_designscreen/".$list->reqid."/".$list->unit_no."/".$sub_list->id."'>View</a></td>        
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_designerview',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
}
function mmar_designscreen(){
        
        $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(5));
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        
        $titleData['session_activate']=$this->utilities->getSession();
        $titleData['session_activate_sts']=1;
        $this->load->view('title',$titleData);
        
        
        
        $nav_tools['tr']="";
        $nav_tools['empcode']=$this->session->userdata("user_id");//storage
        $nav_tools['empname']=$this->employeedetails->getName($this->session->userdata("user_id"));
        $nav_tools['empdept']=$this->employeedetails->getDept($this->session->userdata("user_id"));
        
        $reqid=$this->uri->segment(4);
        $nav_tools['id']=$this->uri->segment(6);
        $getFields_qry=$this->lom_alternate_model->getrequest($reqid);
        foreach($getFields_qry as $list)
        $nav_tools['tr_sub']='';$nav_tools['tr']='';
        
        $maintable=$this->lom_alternate_model->getlivelist($reqid);
        $k=1;$comparisionsheet="";
        $extraarray=array();//print_r($maintable);
        foreach($maintable as $maintr){
            $ref_id=$maintr->ref_id;
            	if(!empty($maintr->field_id)){ $feild=$this->lom_alternate_model->getalternatefields($maintr->field_id);}else{ $feild=$maintr->field_name; }
                if($maintr->field_id=='20'){ if(!empty($maintr->ext)){ $ext="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$maintr->ext." ' >Attachment</a>"; }else{ $ext="-";}  }
                elseif($maintr->field_id=='21'){ $ext="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$maintr->ext." ' >Attachment</a>"; }
                elseif($maintr->field_id=='22'){ if($maintr->ext=='0'){ $ext="NO"; }else{ $ext="YES";} }
                elseif($maintr->field_id>='23' && $maintr->field_id<'33'){ $extraarray[$maintr->field_id]=$maintr->ext; }
                elseif($maintr->field_id=='33'){ $compatibleatta="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$maintr->ext." ' >Attachment</a>"; }
                elseif($maintr->field_id=='39'){  $meattach="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$maintr->ext." ' >Attachment</a>";  }
                else{ $ext=$maintr->ext;}
                if(($maintr->field_id<'23' ||  $maintr->field_id>'33') && $maintr->field_id !='39'){
                $nav_tools['tr'].="<tr>
                    <td>".$k."</td>
                    <td>".$feild."</td>
                    <td>".$ext."</td>
                    <td>".$maintr->alt."</td>        
                </tr>";
            $k++;
                }
        }
        
        $d=1;
            $nav_tools['subtr']="";
            $subtrArr=$this->lom_alternate_model->getlomsub($reqid);
            foreach($subtrArr as $subtrlist)
            {   $nav_tools['subtr'].="<tr>
                    <td>$d</td>
                    <td>".$subtrlist->exitsingpart."</td>
                    <td>".$subtrlist->exitsingmake."</td>
                    </tr>";
            $d++;
            }
            
        //print_r($extraarray);
        $nav_tools['meattach']=$meattach;
        $nav_tools['testplan']=$extraarray['23'];
        $nav_tools['trails']=$extraarray['24'];
        $nav_tools['production_i']=$extraarray['25'];
        $nav_tools['specified']=$extraarray['26'];
        $nav_tools['approvalsug']=$extraarray['27'];
        $nav_tools['trailstext']=$extraarray['28'];
        $nav_tools['compatible']=$extraarray['29'];
        $nav_tools['compatibletext']=$extraarray['30'];
        $nav_tools['phycompatible']=$extraarray['31'];
        $nav_tools['phycompatibletext']=$extraarray['32'];
        $nav_tools['compatibleatta']=$compatibleatta;
        $nav_tools['ref_id']=$ref_id;
        $nav_tools['reqid']=$reqid;//$list->mcode
        $nav_tools['mcode']=$list->mcode;
        $nav_tools['mdesc']=$list->mdesc;
        $nav_tools['unit_no']=$list->unit_no;
        $nav_tools['attachment']=$list->attachment;
        $nav_tools['refmail']=$list->refmail;
        $nav_tools['mailattach']=$list->mailattach;
        $nav_tools['existing']=$list->existing;
        $nav_tools['suggested']=$list->suggested;
        $nav_tools['reason']=$list->reason;
        $nav_tools['alt_part']=$list->alt_part;
        $nav_tools['alt_make']=$list->alt_make;
        $nav_tools['designer']=$list->designer;
        $nav_tools['me_user']=$list->me_user;
        $historyArr=$this->lom_alternate_model->gethisDetails('DC',$reqid); //print_r($historyArr);
        foreach($historyArr as $historyArr_list)
        $nav_tools['comments']=$historyArr_list->comments;
        $nav_tools['category']=$this->lom_alternate_model->getSelectionValue($list->category);
        
        $designArr=$this->lom_alternate_model->ecrdesigner();
        $design_team="";
        $design_team="<option value=''>--select--</option>";
        foreach($designArr as $designArr_list){
            $design_team.="<option value='".$designArr_list->empcode."'>".$this->employeedetails->getName($designArr_list->empcode)."</option>";
            }
        $nav_tools['design_team']=$design_team;
        
        $nav_tools['status']=$this->utilities->selectionBox(
                array('select_name'=>'status',
                    'select_id'=>'status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'lom_status_master'),
                    'table_fields'=>array(array('lom_status_master','sid'),
                      array('lom_status_master','status')),
                    'default_condition'=>'lom_status_master.`delete1`="0" and (lom_status_master.`sid`="1" or lom_status_master.`sid`="3" or lom_status_master.`sid`="2")',
                    'condition'=>'',
                    'order_by'=>array(array('lom_status_master','status','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'required'=>true));
        $nav_tools['confirm']='0';
       if($this->session->userdata("user_id")!=''){
            $this->load->view('inbox/lom_mmar_new_designscreen',$nav_tools);
        }
        else{
            $this->load->view('error');
        }
        $this->load->view('footer'); 
    }
    
    
    function deginer_mmar_comments(){
        //echo 'hello';exit();
        $id=$this->input->post('id');
        $reqid=$this->input->post('reqid');
        $ref_id=$this->input->post('ref_id');
        $unit_no=$this->input->post('unit_no');
        //$designer=$this->input->post('designer');
        $me_user=$this->input->post('me_user');
        
        $arrlisr=$this->lom_alternate_model->getrequest($reqid);    
        foreach($arrlisr as $arrproperties)
        
            $post_array=array('status'=>'0','actiontwo'=>'1','draft'=>'0','comparisan_category'=>'0'); //print_r($post_array);
            $getFields_qry=$this->lom_alternate_model->updatebyme($post_array,$unit_no,$reqid);
            
            $update_array=array('comments'=>$this->input->post('designer_comments').' $ '.$this->input->post('add_inputs'),
                                'date'=>date('Y-m-d'),
                                'live'=>'1'
                                );
            $this->lom_alternate_model->updatebymehis($update_array,$id);
        
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to=$this->employeedetails->getMailId($me_user);
        
            //$from="srikanth_p@medhaindia.com";   
            //$to="srikanth_p@medhaindia.com";
            $subject="Material Master Alternate Part Request Is Approved - ".$unit_no;
            $bcc="srikanth_p@medhaindia.com";
            $cc="mealternatepart@medhaindia.com".",".$this->employeedetails->getMailId($arrproperties->empcode);
            //$cc="";
            $body='Dear Associate,<br><br>';
            $body.="Your material master alternate part request is approved.<br /><b>".$this->input->post('designer_comments')."</b>";
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
            $check_view=$this->lom_alternate_model->checkinlist($this->input->post('forward_to'),$arrproperties->designer,$reqid);
            if($this->input->post('forward_to') !='' && $check_view =='0'){
                    $post_array_me=array('designer'=>$arrproperties->designer.','.$this->input->post('forward_to')); //print_r($post_array);
                    $this->lom_alternate_model->updatebyme($post_array_me,$unit_no,$reqid);
            
                
                    $insert_array=array('reqid'=>$reqid,
                                        'ref_id'=>$ref_id,
                                        'status'=>'DA',
                                        'assocaite'=>$this->input->post('forward_to'),
                                        'live'=>'0'
                                        );
                    //print_r($insert_array);
                    $this->lom_alternate_model->inserthistory($insert_array);
                    
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to=$this->employeedetails->getMailId($this->input->post('forward_to'));
                    
                    //$from="srikanth_p@medhaindia.com";   
                    //$to="srikanth_p@medhaindia.com";
                    $cc="mealternatepart@medhaindia.com";
                    //$cc="";
                    $subject="Material Master Alternate Part Request For Approval : - ".$unit_no;
                    $bcc="srikanth_p@medhaindia.com";
                    $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                    //$click=" Please click <a href='".base_url()."index.php/lom_alternate/mmar_designscreen/".$reqid."/".$unit_no."/session'>here</a> to give the reply.</br>";
                    $body='Dear Associate,<br><br>';
                    $body.="Alternate part request is forwarded to your approval, Please provide your confirmation /Comments for below";
                    $body.='<br><br><table border="1" cellpadding="0" cellspacing="0"><tr style="background-color: #e3e3e3;"><th>Request Number</th><th>Code</th><th>Description</th><th>Reason for Alternate part</th></tr>';
                    $body.='<tr><td>'.$arrproperties->unit_no.'</td>
                            <td>'.$arrproperties->mcode.'</td>
                            <td>'.$arrproperties->mdesc.'</td>
                            <td>'.$this->lom_alternate_model->getSelectionValue($arrproperties->category).'</td></tr></table>';
                    $body.='<br>'.$click.'<br>Regards,<br>';
                    $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    $this->utilities->sendingmail($mailArray);		
                    unset($to,$cc,$bcc,$subject,$body);
            }
       
         redirect('inbox/lom_alternate/mmar_designer_dashboard_list');
    }
    function mmau_designer_dashboard_list(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);

        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        
           $getAdminList=$this->lom_alternate_model->mmaugetdesignerlist($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no<br />
                    <a href='".base_url()."index.php/inbox/lom_alternate/mmau_designscreen/".$list->reqid."/".$list->unit_no."/".$sub_list->id."'>View</a></td>        
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_designerview',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
}
function mmau_designscreen(){
        
        $data['title']="LOM LIST";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        
        //$titleData['session_activate']=$this->utilities->getSession();
        //$titleData['session_activate_sts']=1;
        
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        $nav_tools['tr']="";
        $nav_tools['empcode']=$this->session->userdata("user_id");//storage
        $nav_tools['empname']=$this->employeedetails->getName($this->session->userdata("user_id"));
        $nav_tools['empdept']=$this->employeedetails->getDept($this->session->userdata("user_id"));
        
        $reqid=$this->uri->segment(4);
        $nav_tools['id']=$this->uri->segment(6);
        $getFields_qry=$this->lom_alternate_model->getrequest($reqid);
        foreach($getFields_qry as $list)
        $nav_tools['tr_sub']='';
        $sub=1;
        $subtable=$this->lom_alternate_model->getlomsub($reqid);
        foreach($subtable as $subtable_list){
            $nav_tools['tr_sub'].="<tr>
                    <td style='width:10%;'>".$sub."</td>
                    <td style='width:25%;'>".$subtable_list->exitsingpart."</td>
                    <td style='width:25%;'>".$subtable_list->exitsingmake."</td>        
                </tr>";
            $sub++;
        }
        $maintable=$this->lom_alternate_model->getlivelist($reqid);
        $k=1;$comparisionsheet="";
        $extraarray=array();//print_r($maintable);
        foreach($maintable as $maintr){
            $ref_id=$maintr->ref_id;
            	if(!empty($maintr->field_id)){ $feild=$this->lom_alternate_model->getalternatefields($maintr->field_id);}else{ $feild=$maintr->field_name; }
                if($maintr->field_id=='20'){ if(!empty($maintr->ext)){ $ext="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>"; }else{ $ext="-";} }
                elseif($maintr->field_id=='21'){ $ext="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>"; }
                elseif($maintr->field_id=='22'){ if($maintr->ext=='0'){ $ext="NO"; }else{ $ext="YES";} }
                elseif($maintr->field_id>='23' && $maintr->field_id<'33'){ $extraarray[$maintr->field_id]=$maintr->ext; }
                elseif($maintr->field_id=='33'){ $compatibleatta="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>"; }
                elseif($maintr->field_id=='39'){  $meattach="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>";  }
                else{ $ext=$maintr->ext;}
                if(($maintr->field_id<'23' ||  $maintr->field_id>'33') && $maintr->field_id !='39'){
                $nav_tools['tr'].="<tr>
                    <td>".$k."</td>
                    <td>".$feild."</td>
                    <td>".$ext."</td>
                    <td>".$maintr->alt."</td>        
                </tr>";
            $k++;
                }
        }
        
        $nav_tools['testplan']=$extraarray['23'];
        $nav_tools['trails']=$extraarray['24'];
        $nav_tools['production_i']=$extraarray['25'];
        $nav_tools['specified']=$extraarray['26'];
        $nav_tools['approvalsug']=$extraarray['27'];
        $nav_tools['trailstext']=$extraarray['28'];
        $nav_tools['compatible']=$extraarray['29'];
        $nav_tools['compatibletext']=$extraarray['30'];
        $nav_tools['phycompatible']=$extraarray['31'];
        $nav_tools['phycompatibletext']=$extraarray['32'];
        $nav_tools['compatibleatta']=$compatibleatta;
        
        $nav_tools['mcode']=$list->mcode;
        $nav_tools['mdesc']=$this->utilities->getShortText($list->mcode);
        $nav_tools['category1']=$this->lom_alternate_model->getSelectionValue($list->category);
        $nav_tools['alt_part']=$list->alt_part;
        $nav_tools['alt_make']=$list->alt_make;
        
        $nav_tools['ref_id']=$ref_id;
        $nav_tools['reqid']=$reqid;
        $nav_tools['unit_no']=$list->unit_no;
        $nav_tools['me_user']=$list->me_user;
        $nav_tools['designer']=$list->designer;
        $nav_tools['attachment']=$list->attachment;
        $nav_tools['refmail']=$list->refmail;
        $nav_tools['existing']=$list->existing;
        $nav_tools['suggested']=$list->suggested;
        $nav_tools['reason']=$list->reason;
        
        
        $nav_tools['category']=$this->utilities->selectionBox(
                array('select_name'=>'category',
                    'select_id'=>'category',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'lom_sel_master'),
                    'table_fields'=>array(array('lom_sel_master','id'),
                      array('lom_sel_master','selection')),
                    'default_condition'=>'lom_sel_master.`delete1`="0" and `category`="84"',
                    'condition'=>' and `master_type`="alternate"',
                    'order_by'=>array(array('lom_sel_master','selection','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>$list->category,
                    'debug'=>false,
                    'required'=>''));
        $nav_tools['status']=$this->utilities->selectionBox(
                array('select_name'=>'status',
                    'select_id'=>'status',
                    'select_width'=>150,
                    'select_size'=>3,
                    'select_multiple'=>false,
                   'tables'=>array(0=>'lom_status_master'),
                    'table_fields'=>array(array('lom_status_master','sid'),
                      array('lom_status_master','status')),
                    'default_condition'=>'lom_status_master.`delete1`="0" and (lom_status_master.`sid`="1" or lom_status_master.`sid`="3" or lom_status_master.`sid`="2")',
                    'condition'=>'',
                    'order_by'=>array(array('lom_status_master','status','ASC')),
                    'search'=>false,
                    'search_fields'=>'',
                    'selected_value'=>'',
                    'debug'=>false,
                    'required'=>true));
        
        $designArr=$this->lom_alternate_model->ecrdesigner();
        $design_team="";
        $design_team="<option value=''>--select--</option>";
        foreach($designArr as $designArr_list){
            $design_team.="<option value='".$designArr_list->empcode."'>".$this->employeedetails->getName($designArr_list->empcode)."</option>";
            }
        $nav_tools['design_team']=$design_team;
        
        $nav_tools['confirm']='0';
        if($this->session->userdata("user_id")!=''){
            $this->load->view('inbox/lom_mmau_designscreen',$nav_tools);
        }
        else{
            $this->load->view('error');
        }
        
        $this->load->view('footer'); 
    }
    function mmau_deginer_comments(){
        //echo 'hello';exit();
        //$ref_id=$this->input->post('ref_id');
        $reqid=$this->input->post('reqid');
        $id=$this->input->post('id');
        $index_no=$this->input->post('index_no');
        $unit_no=$this->input->post('unit_no');
        $me_user=$this->input->post('me_user');
        //$designer=$this->input->post('designer');
        
        $arrlisr=$this->lom_alternate_model->getrequest($reqid);    
        foreach($arrlisr as $arrproperties)
            
        //if($this->uri->segment(3)=='approve'){
            //actiontwo
            $post_array=array('actionone'=>'1','status'=>'0'); //print_r($post_array);
            $getFields_qry=$this->lom_alternate_model->updatebyme($post_array,$unit_no,$reqid);
            //Designer approver
            $update_array=array('comments'=>$this->input->post('designer_comments').' $ '.$this->input->post('add_inputs'),
                                'date'=>date('Y-m-d'),
                                'live'=>'1'
                                );
            $this->lom_alternate_model->updatebymehis($update_array,$id);
            
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to=$this->employeedetails->getMailId($me_user);
            
            //$from="srikanth_p@medhaindia.com";   
            //$to="srikanth_p@medhaindia.com";
            $subject="Material Master Alternate Part Updation Request Approved - ".$unit_no;
            $bcc="srikanth_p@medhaindia.com";
            $cc="mealternatepart@medhaindia.com".",".$this->employeedetails->getMailId($arrproperties->empcode);
            //$cc="karunajyothip@medhaindia.com";
            $body='Dear Associate,<br><br>';
            $body.="Your material master alternate part request is approved.<br /><b>".$this->input->post('designer_comments')."</b>";
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
            $check_view=$this->lom_alternate_model->checkinlist($this->input->post('forward_to'),$arrproperties->designer,$reqid);
            if($this->input->post('forward_to') !='' && $check_view =='0'){
                    $post_array_me=array('designer'=>$arrproperties->designer.','.$this->input->post('forward_to')); //print_r($post_array);
                    $this->lom_alternate_model->updatebyme($post_array_me,$unit_no,$reqid);
            
                
                    $insert_array=array('reqid'=>$reqid,
                                        //'ref_id'=>$ref_id,
                                        'status'=>'DA',
                                        'assocaite'=>$this->input->post('forward_to'),
                                        'live'=>'0'
                                        );
                    //print_r($insert_array);
                    $this->lom_alternate_model->inserthistory($insert_array);
                    
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to=$this->employeedetails->getMailId($this->input->post('forward_to'));
                    
                    //$from="srikanth_p@medhaindia.com";   
                    //$to="srikanth_p@medhaindia.com";
                    $cc="mealternatepart@medhaindia.com".",".$this->employeedetails->getMailId($arrproperties->empcode);
                    //$cc="";
                    $subject="Material Master Alternate Part Request For Approval : - ".$unit_no;
                    $bcc="srikanth_p@medhaindia.com";
                    $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                    //$click=" Please click <a href='".base_url()."index.php/lom_alternate/mmar_designscreen/".$reqid."/".$unit_no."/session'>here</a> to give the reply.</br>";
                    $body='Dear Associate,<br><br>';
                    $body.="Alternate part request is forwarded to your approval, Please provide your confirmation /Comments for below";
                    $body.='<br><br><table border="1" cellpadding="0" cellspacing="0"><tr style="background-color: #e3e3e3;"><th>Request Number</th><th>Code</th><th>Description</th><th>Reason for Alternate part</th></tr>';
                    $body.='<tr><td>'.$arrproperties->unit_no.'</td>
                            <td>'.$arrproperties->mcode.'</td>
                            <td>'.$arrproperties->mdesc.'</td>
                            <td>'.$this->lom_alternate_model->getSelectionValue($arrproperties->category).'</td></tr></table>';
                    $body.='<br>'.$click.'<br>Regards,<br>';
                    $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    $this->utilities->sendingmail($mailArray);		
                    unset($to,$cc,$bcc,$subject,$body);
            }
            
            redirect('inbox/lom_alternate/mmau_designer_dashboard_list');
       // }
    }
    function attachmentdwn()
    {
        $file=$this->uri->segment(4);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/lom_mmar_files/'.$file);
        force_download($file,$path);
    }
    function attachmentmmau()
    {
        $file=$this->uri->segment(4);
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/lom_mmau_files/'.$file);
        force_download($file,$path);
    }
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */