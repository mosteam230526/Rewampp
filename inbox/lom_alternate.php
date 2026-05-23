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
          if(!$this->session->userdata("user_id")){
            redirect(base_url());
          }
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
        //    echo $this->db->last_query(); 
           
           $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';$alt="";
       foreach($getAdminList as $list)
        {   
           
            $forel=$this->lom_alternate_model->gethisDetails('DA',$list->reqid);
            foreach($forel as $forellist);
             $get_make=$this->lom_alternate_model->getmake_Details(@$list->reqid);
              foreach ($get_make as $key ) {
              $alt=$key['alt'];
              }
            $nav_tools['tr'].="<tr>
                <td><input type='hidden' id='isreject".$i."' name='isreject".$i."' value='0' />
                    <input type='hidden' id='id".$i."' name='id[]' value='".@$forellist->id."' />
                    <input type='hidden' id='reqid' name='reqid[]' value='".$list->reqid."' />
                    <input type='hidden' id='unit_no' name='unit_no[]' value='".$list->unit_no."' />
                    $list->unit_no<br />
                    <a href='".base_url()."index.php/inbox/lom_alternate/lom_mmau_hodview/".urlencode(base64_encode($list->reqid))."/".$emp_ncrpty."'>View</a></td>        
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td> 
                 <td>".$alt."</td> 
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
        
        $reqid=base64_decode(urldecode($this->uri->segment(4)));
        $getFields_qry=$this->lom_alternate_model->getrequest($reqid); //echo $this->db->last_query(); exit;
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
         $nav_tools['potting_details']=@$list->potting_details;
        $pott_details="";$pott_material="";
        if(!empty($list->potting_details)){
            $pott_array=explode(",",$list->potting_details);
            if($pott_array[0]==1){
                $pott_details="POTTED";
            }elseif ($pott_array[0]==2) {
               $pott_details="NON-POTTED";
            }
            if(!empty($pott_array[1])){
               if($pott_array[1]==3){
                $pott_material="EPOXY";
            }elseif ($pott_array[1]==4) {
               $pott_material="POLY URETHANE";
            }
            elseif ($pott_array[1]==5) {
               if(!empty($pott_array[2])){
                $pott_material=$pott_array[2];
               }
            }  
            }
        $nav_tools['pott_details']=$pott_details;
        $nav_tools['pott_material']=$pott_material;
        }
        
        
        $maintable=$this->lom_alternate_model->getlivelist($reqid);
        $k=1;$comparisionsheet="";
        $extraarray=array();$extraarraynew=array();//print_r($maintable);
        foreach($maintable as $maintr){
            // $ref_id=$maintr->ref_id; $f1="";$f2="";
            // 	if(!empty($maintr->field_id)){ 
            //         $feild=$this->lom_alternate_model->getalternatefields($maintr->field_id);
            //         //echo $this->db->last_query()."<br>";
            //     }else{ 
            //         $feild=$maintr->field_name; 
            //     }
                
                if($maintr->field_id>='23' && $maintr->field_id<'33'){ $extraarray[$maintr->field_id]=$maintr->ext; $extraarraynew[$maintr->field_id]=$maintr->parameterid; }
                elseif($maintr->field_id=='33'){ $compatibleatta="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>"; }
                elseif($maintr->field_id=='39'){  $meattach="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>";  }
                else{ $ext=$maintr->ext;}
                if(($maintr->field_id<'23' ||  $maintr->field_id>'33') && $maintr->field_id !='39'){
                $edit=""; if($maintr->field_id !='20' && $maintr->field_id !='21' && $maintr->field_id !='22'){
                $edit="<input type='hidden' value='".$maintr->parameterid."' id='parameterid' name='parameterid[]' />";
                $f1="<input type='text' value='".$ext."' id='ext' name='ext[]' />";
                $f2="<input type='text' value='".$maintr->alt."' id='alt' name='alt[]' />";
                }
                $multi_alt1=$this->lom_alternate_model->getArraytable('lom_alternate_parameters_multiple',' and reqid="'.$reqid.'" group by `field_id`');
                $cnt_altby_feild=count($multi_alt1);
                $multi_alt2=$this->lom_alternate_model->getArraytable('lom_alternate_parameters_multiple',' and reqid="'.$reqid.'" and `field_id`="'.$maintr->field_id.'" order by `alt_id`');
                
                // echo $this->db->last_query();
                // print('<pre>');print_r($multi_alt2);exit;
                // print('<pre>');print_r(count($multi_alt2));exit;
                
                $nav_tools['tr'].="<tr>
                    <td>".$k."$edit</td>
                    <td>".$feild."</td>
                    <td>".$f1."</td>";
                    if(!empty($multi_alt1) && count($multi_alt1) > 1){
                    $m=1; 
                    foreach($multi_alt2 as $alt2){
                    $nav_tools['tr'].="<td><input type='text' value='".$alt2->alt_cnt_value."' id='alt' name='alter[]' /><input type='hidden' value='".$alt2->alt_id."' id='alt' name='alternate[]' /></td>"; 
                    $nav_tools['altrow_cnt']=$m; 
                    $m++; 
                    }  
                    }   
                    else{$nav_tools['tr'].="<td>".$f2."</td>";$nav_tools['altrow_cnt']=1;}
                    $nav_tools['tr'].="</tr>";
            $k++;
                }
        }
        $Parame_data_exis=$this->lom_alternate_model->getArraytable('lom_alternate_parameters',' and `reqid`="'.$reqid.'" and `field_id` IN(20,21,22) and `live`="1" order by `parameterid`');
        // echo $this->db->last_query(); exit;
        $nav_tools['paramtr']=""; $j=1;
        foreach($Parame_data_exis as $pdtr){
            $feildname=$this->lom_alternate_model->getalternatefields($pdtr->field_id);
            if($pdtr->field_id=='20'){ 
                if(!empty($pdtr->ext)){ 
                    $f1="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$pdtr->ext."'>Attachment</a>"; 
                }else{ 
                    $f1="-";
                } 
            }elseif($pdtr->field_id=='21'){ 
                $f1="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$pdtr->ext."'>Attachment</a>"; 
            }elseif($pdtr->field_id=='22'){
                if($pdtr->ext=='0'){ 
                    $f1="NO"; 
                }else{ 
                    $f1="YES";
                } 
            }
            $nav_tools['paramtr'].= "<tr>
                    <td>".$j."</td>
                    <td colspan='3'>".$feildname."</td>
                    <td colspan='2'>".$f1."</td>   
                </tr>";
            $j++;
        }
        //print_r($extraarray);
        $nav_tools['meattach']=@$meattach;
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
            
            $nav_tools['parameterid23']=$extraarraynew['23'];
            $nav_tools['parameterid24']=$extraarraynew['24'];
            $nav_tools['parameterid25']=$extraarraynew['25'];
            $nav_tools['parameterid26']=$extraarraynew['26'];
            $nav_tools['parameterid27']=$extraarraynew['27'];
            $nav_tools['parameterid28']=$extraarraynew['28'];
            $nav_tools['parameterid29']=$extraarraynew['29'];
            $nav_tools['parameterid30']=$extraarraynew['30'];
            $nav_tools['parameterid31']=$extraarraynew['31'];
        $nav_tools['parameterid32']=$extraarraynew['32'];
        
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
        $nav_tools['disigner_status']="";
        if(!empty($list->designer)){ $t=1;$li_designer=explode(',',$list->designer);
            $nav_tools['disigner_status'].="<tr><th>SL No</th><th>Designer Name</th></tr>";
        foreach($li_designer as $li_list){
                
                $nav_tools['disigner_status'].="<tr>
                    <td>".$t."</td> 
                    <td>".$this->employeedetails->getName($li_list)."</td>
                    </tr>";$t++;
                }
        } 
       
        if($empcode !=''){
            $this->load->view('inbox/lom_mmau_hodview',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer'); 
    }
    
    function updatehod(){
        $parameterid=$this->input->post('parameterid');
        $ext=$this->input->post('ext');
        $alt=$this->input->post('alt');
        $reqid=$this->input->post('reqid'); 
        $alternate=$this->input->post('alternate'); 
        $alter=$this->input->post('alter'); 
        // echo count($alternate); exit;
             
        for($i=0;$i<count($parameterid);$i++){
        $post_array=array('ext'=>$ext[$i],'alt'=>$alt[$i]); //print_r($post_array);
        $post_array = $this->security->xss_clean($post_array);
        
        // print('<pre>');print_r($parameterid[$i]);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$parameterid[$i]);
        // $post_altValues_array=array('alt'=>$alt[$i]);

        }

        for($j=0;$j < count($alternate); $j++){
            $post_array_alt=array('alt_cnt_value'=>$alter[$j]); //print_r($post_array);
            $post_array_alt_id=array('alt_id'=>$alternate[$j]); //print_r($post_array);
            $post_array_alt = $this->security->xss_clean($post_array_alt);
            $this->lom_alternate_model->updateData('lom_alternate_parameters_multiple',$post_array_alt,$post_array_alt_id);
            // print('<pre>');print_r($post_array_alt);
            // print('<pre>');print_r($post_array_alt_id);

        }
        // exit;
        
        //if($this->input->post('replaceall')=='on'){$replaceall='1';}
        //if($this->input->post('replaceallno')=='on'){$replaceall='0';}
        if($this->input->post('trails')=='on'){ $trails='1';}
        if($this->input->post('trailsno')=='on'){ $trails='0';}
        if($this->input->post('specified')=='on'){ $specified='1';}
        if($this->input->post('specifiedno')=='on'){ $specified='0';}
        if($this->input->post('approvalsug')=='on'){ $approvalsug='1';}
        if($this->input->post('approvalsugno')=='on'){ $approvalsug='0';}
        if($this->input->post('compatible')=='on'){ $compatible='1';}
        if($this->input->post('compatibleno')=='on'){ $compatible='0';}
        if($this->input->post('phycompatible')=='on'){ $phycompatible='1';}
        if($this->input->post('phycompatibleno')=='on'){ $phycompatible='0';}
        
        $post_array=array('ext'=>$compatible); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid29'));
        $post_array=array('ext'=>$trails); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid24'));
        $post_array=array('ext'=>$specified); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid26'));
        $post_array=array('ext'=>$approvalsug); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid27'));
        $post_array=array('ext'=>$phycompatible); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid31'));
        $post_array=array('ext'=>$this->input->post('compatibletext')); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid30'));
        $post_array=array('ext'=>$this->input->post('phycompatibletext')); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid32'));
        $post_array=array('ext'=>$this->input->post('testplan')); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid23'));
        $post_array=array('ext'=>$this->input->post('trailstext')); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid28'));
        $post_array=array('ext'=>$this->input->post('production_i')); //print_r($post_array);
        $getFields_qry=$this->lom_alternate_model->updateparameterbyme($post_array,$this->input->post('parameterid25'));
        
        $empcode=$this->session->userdata("user_id");
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        redirect('inbox/lom_alternate/lom_mmau_hodview/'.urlencode(base64_encode($reqid)).'/'.$emp_ncrpty);
    }
function approval(){ //echo 'hello';exit();
        //getting post values 
        $reqid=$this->input->post('reqid');
        $unit_no=$this->input->post('unit_no');
        $remarks=$this->input->post('remarks');
        $id=$this->input->post('id');
        
        //print_r($slno);
        for($i=1;$i<=count($reqid);$i++){ 
            //$list=$this->lommodel->getNtryDetails($reqid[$i-1]);//print_r($list);
            //$createdby=$list['createdby'];
            //$hod=$list['hod'];
            
            $array_update=array('hod'=>$this->input->post('hod')); //echo $reqid[$i-1];//print_r($array_update);
            $array_update = $this->security->xss_clean($array_update);
            $getpartList=$this->lom_alternate_model->hodupdate($array_update,$reqid[$i-1]);
            
            
            $getFields_qry=$this->lom_alternate_model->getrequest($reqid[$i-1]);
            foreach($getFields_qry as $list)
                
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==0){ 
            $array_update=array('hodapproved'=>1,'date'=>date('Y-m-d H:i:s')); //echo $reqid[$i-1];//print_r($array_update);
            $array_update = $this->security->xss_clean($array_update);
            $getpartList=$this->lom_alternate_model->hodupdate($array_update,$reqid[$i-1]);
            $insert_array=array('reqid'=>$reqid[$i-1],
                                'status'=>'A',
                                'comments'=>'Hod Approved',
                                'assocaite'=>$this->input->post('hod'),
                                'date'=>date('Y-m-d-H:i:s')
                            );
            //print_r($insert_array);
            $insert_array = $this->security->xss_clean($insert_array);
            $this->lom_alternate_model->inserthistory($insert_array);
            
            $from=$this->employeedetails->getMailId($list->hod);
            $to=$this->employeedetails->getMailId($list->empcode);
        
        
            //$from="srikanth_p@medha.com";   
            //$to="srikanth_p@medha.com";
            $subject="Material Master Alternate Part Updation Request Is Approved - ".$unit_no[$i-1];
            $bcc='';
            $cc="mealternatepart@medha.com";
            //$cc="karunajyothip@medha.com";
            $body='Dear Associate,<br><br>';
            $body.="Your material master alternate part updation request is approved and released to material master team";
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($list->hod).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
            $update_array=array('delete1'=>'0');   //print_r($update_array); 
            if(!empty($id[$i-1])){
            $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
            
            $this->lom_alternate_model->updatebymehisdesigner($update_array,$reqid[$i-1]); }
            
            
            
            }
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==1){ 
                
               
                
            $post_update=array('hodapproved'=>'R','status'=>2);//print_r($post_update);
            $getpartList=$this->lom_alternate_model->hodupdate($post_update,$reqid[$i-1]);
            
            $insert_array=array('reqid'=>$reqid[$i-1],
                                'status'=>'R',
                                'comments'=>$remarks[$i-1],
                                'assocaite'=>$this->input->post('hod'),
                                'date'=>date('Y-m-d-H:i:s')
                            );
            //print_r($insert_array);
            $insert_array = $this->security->xss_clean($insert_array);
            $this->lom_alternate_model->inserthistory($insert_array);
        
            $from=$this->employeedetails->getMailId($list->hod);
            $to=$this->employeedetails->getMailId($list->empcode);
        
        
            //$from="srikanth_p@medha.com";   
            //$to="srikanth_p@medha.com";
            $subject="Material Master Alternate Part Updation Request Is Rejected - ".$unit_no[$i-1];
            $bcc='';
            $cc="";
            //$cc="karunajyothip@medha.com";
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
        //    echo $this->db->last_query(); exit;
          // print_r($getAdminList);exit;
        
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';

       foreach($getAdminList as $sub_list)
        {
            // echo $sub_list->reqid;exit;
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            // print_r($getFields_qry);exit;
            $his_this=$this->lom_alternate_model->gethisDetails('DC',$sub_list->reqid);
            // echo "1";print_r($his_this);exit;
        foreach($his_this AS $his_this_list)
                $comments= $his_this_list->comments;
            // $this->lom_alternate_model->gethisDetails('5',$list->reqid)
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no<br />
                    <a href='".base_url()."index.php/inbox/lom_alternate/mmar_designscreen/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."'>View</a></td>        
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>
                <td>".$comments."</td>
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>    
                <td>".date('d-m-Y-H:i:s',strtotime($sub_list->timestamp))."</td>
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
        
        $reqid=base64_decode(urldecode($this->uri->segment(4)));
        $nav_tools['id']=$this->uri->segment(6);
        $nav_tools['hodid']=$this->uri->segment(7);
        // echo $reqid;exit;
        $getFields_qry=$this->lom_alternate_model->getrequest($reqid);
        // echo $this->db->last_query();exit;
        foreach($getFields_qry as $list)
        $nav_tools['tr_sub']='';$nav_tools['tr']='';
        // 10-06-2019
         
            $historyArr=$this->lom_alternate_model->getHisdata($reqid);
            // print_r($historyArr);exit;
            foreach($historyArr as $historyRow)
            {
                   @$nav_tools['history'].="<tr>
                    <td>".date('d-m-Y-H:i:s',strtotime($historyRow->date))."</td>
                    <td>".$historyRow->comments."</td>
                    <td>".$this->lom_alternate_model->getStatusValue($historyRow->status)."</td>
                    <td>".$this->employeedetails->getName($historyRow->assocaite)."</td>
                    </tr>";
            }
            //echo $reqid;
        $maintable=$this->lom_alternate_model->getlivelist($reqid);
        // echo $this->db->last_query();exit;
        $k=1;$comparisionsheet="";
        $extraarray=array();//print_r($maintable);
        foreach($maintable as $maintr){
            
            $color=0;
            
                $ref_id=$maintr->ref_id;
            	if(!empty($maintr->field_id)){ //$feild=$this->lom_alternate_model->getalternatefields($maintr->field_id);
                    $feild=$this->lom_alternate_model->getnewalternatefields($maintr->field_id);
                    $color=$this->lom_alternate_model->getnewalternatefieldscolor($maintr->field_id);
                    $color_code="";
                    $no_ext=preg_replace('/[^.0-9]/','',$maintr->ext);
                    $no_alt=preg_replace('/[^.0-9]/','',$maintr->alt);
                    if($color =='1' && $no_ext == $no_alt && !empty($no_ext) && !empty($no_alt)){ if($maintr->parameterid==5211){ $s=5; }  $color_code="green"; }
                    elseif($color =='1' && $no_ext != $no_alt && !empty($no_ext) && !empty($no_alt)){ $color_code="red"; }
                    elseif($color =='2' && ($no_ext == $no_alt || $no_ext < $no_alt) && !empty($no_ext) && !empty($no_alt)){ $color_code="green"; }
                    elseif($color =='2' && ($no_ext > $no_alt) && !empty($no_ext) && !empty($no_alt)){ $color_code="red"; }
                    elseif($color =='3' && ($no_ext == $no_alt || $no_ext > $no_alt) && !empty($no_ext) && !empty($no_alt)){ $color_code="green"; }
                    elseif($color =='3' && ($no_ext < $no_alt) && !empty($no_ext) && !empty($no_alt)){ $color_code="red"; }

                }else{ $feild=$maintr->field_name; }
                
                if($maintr->field_id>='23' && $maintr->field_id<'34'){ $extraarray[$maintr->field_id]=$maintr->ext; ;}
                elseif($maintr->field_id=='20' || $maintr->field_id=='21'){ $ext="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$maintr->ext." ' >Attachment</a>"; if(empty($maintr->field_id)){ $ext="";} }
                elseif($maintr->field_id=='22'){ if($maintr->ext=='0'){ $ext="NO"; }else{ $ext="YES";} }
                elseif($maintr->field_id=='39'){
                    //echo $maintr->field_id;
                    $extraarray[$maintr->field_id]=$maintr->ext;   
                }
                else{ $ext=$maintr->ext;}
                if(($maintr->field_id<'23' ||  $maintr->field_id>'34') && $maintr->field_id !='39'){
                        $ref_id=$maintr->ref_id;
                        //if($maintr->field_id =='20'){ echo $maintr->ext;}
                        $nav_tools['tr'].="<tr>
                                            <td>".$k."</td>
                                            <td>".$feild."</td>
                                            <td>".$maintr->uom."</td>
                                            <td>".$ext."</td>
                                            <td>".$maintr->alt."</td>
                                            <td>".$maintr->remarks."</td>
                                            <td style='background-color: ".@$color_code.";'></td>
                    
                                            </tr>";
                            $k++;
                }
                
                
            
            /*$ref_id=$maintr->ref_id;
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
                }*/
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
        $nav_tools['meattach']="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$extraarray['39']." ' >Attachment</a>";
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
        $nav_tools['compatibleatta']="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$extraarray['33']." ' >Attachment</a>";
        $nav_tools['ref_id']=$ref_id;
        $nav_tools['reqid']=$reqid;//$list->mcode
        $nav_tools['mcode']=$list->mcode;
        $nav_tools['mdesc']=$list->mdesc;
        $nav_tools['unit_no']=$list->unit_no;
        $nav_tools['attachment']="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$extraarray['21']." ' >Attachment</a>";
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
        foreach($historyArr as $historyArr_list);
        $nav_tools['comments']=$historyArr_list->comments;
        $nav_tools['category']=$this->lom_alternate_model->getSelectionValue($list->category);
        
        $designArr=$this->lom_alternate_model->mmardesigner1();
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
        $nav_tools['suggested_result']=$this->lom_alternate_model->getArraytable('lom_alternate_suggested',' and `reqid`="'.$reqid.'" and `designer`="'.$this->session->userdata("user_id").'" order by `id`');
       if($this->session->userdata("user_id")!=''){
            $this->load->view('inbox/lom_mmar_new_designscreen',$nav_tools);
        }
        else{
            $this->load->view('error');
        }
        $this->load->view('footer'); 
    }
    
    
    function deginer_mmar_comments(){
        
        $id=$this->input->post('id');
        $reqid=$this->input->post('reqid');
        $ref_id=$this->input->post('ref_id');
        $unit_no=$this->input->post('unit_no');
        //$designer=$this->input->post('designer');
        $me_user=$this->input->post('me_user');
        $m_type="Approved";
        $acc_rej=$this->input->post('acc_rej');
        if($acc_rej =='2'){ $m_type="Rejected"; }
        $arrlisr=$this->lom_alternate_model->getrequest($reqid);    
        foreach($arrlisr as $arrproperties)
        
            $post_array=array('status'=>'0','actiontwo'=>'1','draft'=>'0','comparisan_category'=>'0'); //print_r($post_array);
            $getFields_qry=$this->lom_alternate_model->updatebyme($post_array,$unit_no,$reqid);
            
            $hodid=$this->input->post('hodid');
            $design_comments=$this->input->post('designer_comments');
            // echo $hodid;exit;
            if($hodid ==1){
                
                $post_arraynew=array('designer'=>$arrproperties->designer.",".$this->session->userdata("user_id")); //print_r($post_array);
                 $post_arraynew = $this->security->xss_clean($post_arraynew);
                $getFields_qry=$this->lom_alternate_model->updatebyme($post_arraynew,$unit_no,$reqid);
            
                
                $design_comments="Reply Given By HOD";
                
                 $insert_array=array('reqid'=>$reqid,
                                     'ref_id'=>$ref_id,
                                     'status'=>'DA',
                                     'comments'=>$this->input->post('designer_comments').' $ '.$this->input->post('add_inputs'),
                                     'assocaite'=>$this->session->userdata("user_id"),
                                     'live'=>'1',
                                     'date'=>date('Y-m-d-H:i:s')
                                    );
                  $insert_array = $this->security->xss_clean($insert_array);
                 $this->lom_alternate_model->inserthistory($insert_array);
                 echo $this->db->last_query();exit;
            }
            
            $update_array=array('comments'=>$design_comments.' $ '.$this->input->post('add_inputs'),
                                'date'=>date('Y-m-d-H:i:s'),
                                'live'=>'1'
                                );
             $update_array = $this->security->xss_clean($update_array);
            $this->lom_alternate_model->updatebymehis($update_array,$id);
            // echo $this->db->last_query();exit;

            /* tag no : 17245 by sampath start */ 

            $desnr_conclus=@$this->input->post('desnr_conclus');
            $sug_remarks=@$this->input->post('sug_remarks');
            $sug_id=@$this->input->post('sug_id');

            $samp_eval=@$this->input->post('samp_eval');
            $samp_type=@$this->input->post('samp_type');

            if(count(@$desnr_conclus)>0){
                for($f=0;$f<count(@$desnr_conclus);$f++){
                    $suggst_data=array('desnr_conclus'=>@$desnr_conclus[$f],
                                       'remarks'=>@$sug_remarks[$f],
                                       'samp_eval'=>@$samp_eval[$f],
                                       'samp_type'=>@$samp_type[$f],
                                       'designer_date'=>date('Y-m-d')
                                       );
                     $suggst_data = $this->security->xss_clean($suggst_data);
                    $this->lom_alternate_model->updateData('lom_alternate_suggested',$suggst_data,array('id'=>@$sug_id[$f],'reqid'=>$reqid));
                }
            }           
            
            /* tag no : 17245 by sampath end */ 
        
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to=$this->employeedetails->getMailId($me_user);
        
            //$from="srikanth_p@medha.com";   
            //$to="srikanth_p@medha.com";
            $subject="Material Master Alternate Part Request Is ".$m_type." - ".$unit_no;
            $bcc="";
            $cc="mealternatepart@medha.com".",".$this->employeedetails->getMailId($arrproperties->empcode);
            //$cc="";
            $body='Dear Associate,<br><br>';
            $body.="Your material master alternate part request is $m_type.<br /><b>".$this->input->post('designer_comments')."</b>";
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
            $check_view=$this->lom_alternate_model->checkinlist($this->input->post('forward_to'),$arrproperties->designer,$reqid);
            if($this->input->post('forward_to') !='' && $check_view =='0'){
                    $post_array_me=array('designer'=>$arrproperties->designer.','.$this->input->post('forward_to')); //print_r($post_array);
                     $post_array_me = $this->security->xss_clean($post_array_me);
                    $this->lom_alternate_model->updatebyme($post_array_me,$unit_no,$reqid);
            
                
                    $insert_array=array('reqid'=>$reqid,
                                        'ref_id'=>$ref_id,
                                        'status'=>'DA',
                                        'assocaite'=>$this->input->post('forward_to'),
                                        'live'=>'0'
                                        );
                    //print_r($insert_array);
                     $insert_array = $this->security->xss_clean($insert_array);
                    $this->lom_alternate_model->inserthistory($insert_array);
                    
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to=$this->employeedetails->getMailId($this->input->post('forward_to'));
                    
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $cc="mealternatepart@medha.com";
                    //$cc="";
                    $subject="Material Master Alternate Part Request For Approval : - ".$unit_no;
                    $bcc="";
                    $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                    //$click=" Please click <a href='".base_url()."index.php/lom_alternate/mmar_designscreen/".$reqid."/".$unit_no."/session'>here</a> to give the reply.</br>";
                    $body='Dear Associate,<br><br>';
                    $body.="Alternate part identified,comparision details forwarded to you for approval, Please provide your confirmation /Comments for suggested part below item";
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
            
         if($hodid=='1'){ redirect('inbox/lom_alternate/mmar_designer_dashboard_listbyhod'); }
         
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
           // echo $this->db->last_query();
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            //print_r($getFields_qry);
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no<br />
                    <a href='".base_url()."index.php/inbox/lom_alternate/mmau_designscreen/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."'>View</a></td>        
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
        
        $reqid=base64_decode(urldecode($this->uri->segment(4)));
        $nav_tools['id']=$this->uri->segment(6);
        $nav_tools['hodid']=$this->uri->segment(7);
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
                // print('<pre>');print_r($feild);exit;
                
                if($maintr->field_id>='23' && $maintr->field_id<'33'){ $extraarray[$maintr->field_id]=$maintr->ext; }
                elseif($maintr->field_id=='33'){ $compatibleatta="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>"; }
                elseif($maintr->field_id=='39'){   $meattach="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' >Attachment</a>";  }
                else{ $ext=$maintr->ext;}
                
                $multi_alt1=$this->lom_alternate_model->getArraytable('lom_alternate_parameters_multiple',' and reqid="'.$reqid.'" group by `field_id`');
                $cnt_altby_feild=count($multi_alt1);
                $multi_alt2=$this->lom_alternate_model->getArraytable('lom_alternate_parameters_multiple',' and reqid="'.$reqid.'" and `field_id`="'.$maintr->field_id.'"  order by `alt_id`');
                

                if(($maintr->field_id<'23' ||  $maintr->field_id>'33') && $maintr->field_id !='39'){
                $nav_tools['tr'].="<tr>
                    <td>".$k."</td>
                    <td>".$feild."</td>
                    <td>".$ext."</td>";
                    if(!empty($multi_alt1) && count($multi_alt1) > 1){
                        $m=1; 
                    foreach($multi_alt2 as $alt2){
                    $nav_tools['tr'].="<td>".$alt2->alt_cnt_value."</td>"; 
                    $nav_tools['altrow_cnt']=$m; 
                    $m++; 
                    }  
                    }
                    else{$nav_tools['tr'].="<td>".$maintr->alt."</td>";$nav_tools['altrow_cnt']=1;}                      

                    $nav_tools['tr'].="</tr>";
                $k++;
                }
                

        }
      
        $Parame_data_exis=$this->lom_alternate_model->getArraytable('lom_alternate_parameters',' and `reqid`="'.$reqid.'" and `field_id` IN(20,21,22) and `live`="1" order by `parameterid`');
        // print('<pre>');print_r($Parame_data_exis);exit;
        $nav_tools['paramtr']=""; $j=1;
        foreach($Parame_data_exis as $pdtr){
            $feildname=$this->lom_alternate_model->getalternatefields($pdtr->field_id); 
            // print('<pre>');print_r($feildname);exit;
            if($pdtr->field_id=='20'){ 
                if(!empty($pdtr->ext)){ 
                    $f1="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$pdtr->ext."'>Attachment</a>"; 
                }else{ 
                    $f1="-";
                } 
            }elseif($pdtr->field_id=='21'){ 
                $f1="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$pdtr->ext."'>Attachment</a>"; 
            }elseif($pdtr->field_id=='22'){
                if($pdtr->ext=='0'){ 
                    $f1="NO"; 
                }else{ 
                    $f1="YES";
                } 
            }
            $nav_tools['paramtr'].= "<tr>
                    <td>".$j."</td>
                    <td colspan='3'>".$feildname."</td>
                    <td colspan='2'>".$f1."</td>   
                </tr>";
                
            $j++;
        }  
  
        $nav_tools['meattach']=@$meattach;
        $nav_tools['testplan']=@$extraarray['23'];
        $nav_tools['trails']=@$extraarray['24'];
        $nav_tools['production_i']=@$extraarray['25'];
        $nav_tools['specified']=@$extraarray['26'];
        $nav_tools['approvalsug']=@$extraarray['27'];
        $nav_tools['trailstext']=@$extraarray['28'];
        $nav_tools['compatible']=@$extraarray['29'];
        $nav_tools['compatibletext']=@$extraarray['30'];
        $nav_tools['phycompatible']=@$extraarray['31'];
        $nav_tools['phycompatibletext']=@$extraarray['32'];
        $nav_tools['compatibleatta']=@$compatibleatta;
        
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
         $nav_tools['potting_details']=@$list->potting_details;
        $pott_details="";$pott_material="";
        if(!empty($list->potting_details)){
            $pott_array=explode(",",$list->potting_details);
            if($pott_array[0]==1){
                $pott_details="POTTED";
            }elseif ($pott_array[0]==2) {
               $pott_details="NON-POTTED";
            }
            if(!empty($pott_array[1])){
               if($pott_array[1]==3){
                $pott_material="EPOXY";
            }elseif ($pott_array[1]==4) {
               $pott_material="POLY URETHANE";
            }
            elseif ($pott_array[1]==5) {
               if(!empty($pott_array[2])){
                $pott_material=$pott_array[2];
               }
            }  
            }
        $nav_tools['pott_details']=$pott_details;
        $nav_tools['pott_material']=$pott_material;
        }
        
        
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
        $m_type="Approved";
        $acc_rej=$this->input->post('acc_rej');
        if($acc_rej =='2'){ $m_type="Rejected"; }
        
        $arrlisr=$this->lom_alternate_model->getrequest($reqid);    
        foreach($arrlisr as $arrproperties)
            
        //if($this->uri->segment(3)=='approve'){
            //actiontwo
            $post_array=array('actionone'=>'1','status'=>'0'); //print_r($post_array);
            $getFields_qry=$this->lom_alternate_model->updatebyme($post_array,$unit_no,$reqid);
            //Designer approver
            
            $hodid=$this->input->post('hodid');
        
            $design_comments=$this->input->post('designer_comments');
            if($hodid ==1){
                
                $post_arraynew=array('designer'=>$arrproperties->designer.",".$this->session->userdata("user_id")); //print_r($post_array);
                 $post_arraynew = $this->security->xss_clean($post_arraynew);
                $getFields_qry=$this->lom_alternate_model->updatebyme($post_arraynew,$unit_no,$reqid);
            
                
                $design_comments="Reply Given By HOD";
                
                 $insert_array=array('reqid'=>$reqid,
                                     'status'=>'DA',
                                     'comments'=>$this->input->post('designer_comments').' $ '.$this->input->post('add_inputs'),
                                     'assocaite'=>$this->session->userdata("user_id"),
                                     'live'=>'1',
                                     'date'=>date('Y-m-d-H:i:s')
                                    );
                  $insert_array = $this->security->xss_clean($insert_array);
                 $this->lom_alternate_model->inserthistory($insert_array);
            }
            
            
            $update_array=array('comments'=>$design_comments.' $ '.$this->input->post('add_inputs'),
                                'date'=>date('Y-m-d-H:i:s'),
                                'live'=>'1'
                                );
             $update_array = $this->security->xss_clean($update_array);
            $this->lom_alternate_model->updatebymehis($update_array,$id);
            
            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            $to=$this->employeedetails->getMailId($me_user);
            
            //$from="srikanth_p@medha.com";   
            //$to="srikanth_p@medha.com";
            $subject="Material Master Alternate Part Updation Request ".$m_type." - ".$unit_no;
            $bcc="";
            $cc="mealternatepart@medha.com".",".$this->employeedetails->getMailId($arrproperties->empcode);
            //$cc="karunajyothip@medha.com";
            $body='Dear Associate,<br><br>';
            $body.="Your material master alternate part request is $m_type.<br /><b>".$this->input->post('designer_comments')."</b>";
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
            $check_view=$this->lom_alternate_model->checkinlist($this->input->post('forward_to'),$arrproperties->designer,$reqid);
            if($this->input->post('forward_to') !='' && $check_view =='0'){
                    $post_array_me=array('designer'=>$arrproperties->designer.','.$this->input->post('forward_to')); //print_r($post_array);
                     $post_array_me = $this->security->xss_clean($post_array_me);
                    $this->lom_alternate_model->updatebyme($post_array_me,$unit_no,$reqid);
            
                
                    $insert_array=array('reqid'=>$reqid,
                                        //'ref_id'=>$ref_id,
                                        'status'=>'DA',
                                        'assocaite'=>$this->input->post('forward_to'),
                                        'live'=>'0'
                                        );
                    //print_r($insert_array);
                     $insert_array = $this->security->xss_clean($insert_array);
                    $this->lom_alternate_model->inserthistory($insert_array);
                    
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to=$this->employeedetails->getMailId($this->input->post('forward_to'));
                    
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $cc="mealternatepart@medha.com".",".$this->employeedetails->getMailId($arrproperties->empcode);
                    //$cc="";
                    $subject="Material Master Alternate Part Request For Approval : - ".$unit_no;
                    $bcc="";
                    $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                    //$click=" Please click <a href='".base_url()."index.php/lom_alternate/mmar_designscreen/".$reqid."/".$unit_no."/session'>here</a> to give the reply.</br>";
                    $body='Dear Associate,<br><br>';
                    $body.="Alternate part identified,comparision details forwarded to you for approval, Please provide your confirmation /Comments for suggested part below item";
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
            if($hodid=='1'){ redirect('inbox/lom_alternate/mmar_designer_dashboard_listbyhod'); }
         
            redirect('inbox/lom_alternate/mmau_designer_dashboard_list');
       // }
    }
    function attachmentdwn_dec()
    {
        $file=$this->uri->segment(4);
        // echo $file;exit;
        //  $file=base64_decode(($this->uri->segment(4)));
        //  echo $file;exit;
        $this->load->helper('download');
        $path=file_get_contents(getcwd().'/application/views/lom_mmar_files/'.$file);
        force_download($file,$path);
    }
     function attachmentdwn()
    {
        $file=$this->uri->segment(4);
        // echo $file;exit;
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
    function mmar_designer_dashboard_list_notfound(){
    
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
        
          $getAdminList=$this->lom_alternate_model->getdesignerlistnotfound($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no<br />
                    <a href='".base_url()."index.php/lom_alternate/designerinsert/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."'>View</a></td>        
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_designerviewnotfound',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function mmar_and_mmau_peer(){

    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902150";
          $getAdminList=$this->lom_alternate_model->getpeer($empcode); //echo $this->db->last_query(); exit;
        
        //print_r($getAdminList);

           //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            // print_r($getFields_qry);exit;
            foreach($getFields_qry as $list);
              
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no
                    <br /><a href='".base_url()."index.php/lom_alternate/peer_verify_mmar11/$sub_list->reqid/$list->unit_no/$emp_ncrpty/$sub_list->id'>View</a></td>        
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>   
                <td>".$this->employeedetails->getName($list->me_user)."</td>
                <td>".$list->mydate."</td>     
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_peer',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function mmcr_peer()
    {    
        $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getmmcrpeer($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';

          // print_r($getAdminList);exit;

       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getunitno($sub_list->unit_no);
            // print_r($getFields_qry);exit;
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>".@$list->index_no."
                    <br /> <a class='fancybox fancybox.ajax' href='".base_url()."/index.php/lom_material_change/history1/".$sub_list->unit_no."'>History</a><br/>
                    <a href='".base_url()."index.php/lom_material_change/mmcr_peer_verify11/".@$list->unit_no."/".@$list->index_no."/".@$emp_ncrpty."/".@$sub_list->id."'>View</a>
                           
                <td>".$this->employeedetails->getName(@$list->empcode)."</td>
                <td>".$this->employeedetails->getDept(@$list->empcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue(@$list->category)."</td>
                 <td>".$this->lom_alternate_model->getSelectionValue(@$list->category)."</td>        
                </tr>";
            
            $i++;
        }
        if($empcode !=''){
            $this->load->view('inbox/lom_mmcrpeer',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function mmcr_usercomments_db(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getmmcruserreply($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
           //echo $this->db->last_query();
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getunitno($sub_list->unit_no);
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>$list->index_no
                    <br />
                    <a href='".base_url()."index.php/lom_material_change/mmcr_usercomments/".$list->unit_no."/".$emp_ncrpty."/".$sub_list->id."'>View</a>
                           
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                <td>".$this->employeedetails->getDept($list->empcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_mmcruserreply',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function mmcr_user_purch(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getmmcruserreply($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getunitno($sub_list->unit_no);
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>$list->index_no
                    <br />
                    <a href='".base_url()."index.php/lom_material_change/mmcr_usercomments/".$list->unit_no."/".$emp_ncrpty."/".$sub_list->id."'>View</a>
                           
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                <td>".$this->employeedetails->getDept($list->empcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_mmcruserreply',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }

     $this->load->view('footer');
    }
    function mmar_usercomments_db(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getmmaruserreply($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
                //alternatepartcomments/".$reqid."/".$emp_ncrpty."  mmau_alternatepartcomments/".$reqid."/".$emp_ncrpty.       
            
            $his_this=$this->lom_alternate_model->gethisDetails('5',$list->reqid);
            foreach($his_this AS $his_this_list);
            
            $to_day=date('Y-m-d',strtotime("+35days"));
            $closingdate=$this->lom_alternate_model->getnoofcompleteddaysfuture(date('Y-m-d',strtotime($his_this_list->timestamp)),$to_day);
            //foreach($closingdatelist as $closingdate);//print_r($closingdatelist);
            //exit();
            $noofday=$this->lom_alternate_model->getnoofcompleteddays(date('Y-m-d',strtotime($his_this_list->timestamp)),date('Y-m-d'));
        //exit();
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no
                    <br />
                    <a href='".base_url()."index.php/lom_alternate/alternatepartcomments1/".$list->reqid."/".$emp_ncrpty."/".$sub_list->id."'>View</a>
                           
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>
                <td>".$his_this_list->comments."</td>
                <td>".date('d-m-Y',strtotime($his_this_list->timestamp))."</td>
                <td>".date('d-m-Y',strtotime($closingdate[15]['date']))."</td>
                <td>".$noofday."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_mmcruserreply',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function mmau_usercomments_db(){
        $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getmmauuserreply($empcode); //to get all records under HOD  from db
          //echo $this->db->last_query();
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
                     
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no
                    <br />
                    <a href='".base_url()."index.php/lom_alternate/mmau_alternatepartcomments1/".$list->reqid."/".$emp_ncrpty."/".$sub_list->id."'>View</a>
                           
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                <td>".$this->employeedetails->getDept($list->empcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_mmcruserreply',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function mmar_usercomments_db_approval(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getmmaruserreplyapproval($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
            if($list->typeofrequest=="2"){ $module="ALTERNATE PART REQUEST";}
            elseif($list->typeofrequest=="3"){ $module="ALTERNATE PART UPDATION";}
                //alternatepartcomments/".$reqid."/".$emp_ncrpty."  mmau_alternatepartcomments/".$reqid."/".$emp_ncrpty.       
                
            $nav_tools['tr'].="<tr>
                <td><input type='hidden' id='isreject".$i."' name='isreject".$i."' value='0' />
                    <input type='hidden' id='id' name='id[]' value='".$sub_list->id."' />
                    <input type='hidden' id='reqid' name='reqid[]' value='".$sub_list->reqid."' />
                        <input type='radio' id='approve".$i."' name='approve".$i."' onchange='oncheck1(".$i.")' />
                    <input type='radio' id='reject".$i."'  name='approve".$i."' onchange='oncheck2(".$i.")' />
                   <span style='display: none' id='spanshow".$i."' name='spanshow' ><textarea id='remarks".$i."' name='remarks[]' ></textarea></span></td>
                <td>$list->unit_no
                    <br />
                    <a href='".base_url()."index.php/lom_alternate/approvalalternatepartcomments/".urlencode(base64_encode($list->reqid))."/".$emp_ncrpty."/".$sub_list->id."'>View</a>
                           
                <td>".@$module."</td>
                <td>".$this->employeedetails->getName($list->me_user)."</td>
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                <td>".$this->employeedetails->getDept($list->empcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_hodapprove',$nav_tools);
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    
    function ucphodupdate(){ 
       
        $id=$this->input->post('id');
        $remarks=$this->input->post('remarks');
        $reqid=$this->input->post('reqid');

        for($i=1;$i<=count($id);$i++){            
            $arrlisr=$this->lom_alternate_model->getrequest($reqid[$i-1]);    
            foreach($arrlisr as $arrproperties);
            
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==0){ 
            
            $update_array=array('delete1'=>'0','date'=>date('Y-m-d h:i:s'),'apprv_beforeucp'=>'1');    //,'date'=>date('Y-m-d h:i:s') 
            $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
            
            $update_array=array('delete1'=>'0','date'=>'0000-00-00 00:00:00'); 
            $this->lom_alternate_model->hoduseupdate($update_array,$id[$i-1],'1');
            
            $comments=$this->lom_alternate_model->getlatesthistory($arrproperties->reqid);
            
            $from=$this->employeedetails->getMailId($arrproperties->me_user);
            $to=$this->employeedetails->getMailId($arrproperties->empcode);               

            $subject="Material Master Alternate Part Request For User Confirmation- ".$arrproperties->unit_no;
            $bcc="";
            //$cc="";
            $cc="mealternatepart@medha.com";
            $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
            //$click=" Please click <a href='".base_url()."index.php/lom_alternate/alternatepartcomments/".$reqid."/".$emp_ncrpty."/'>here</a> to give the reply.</br>";
            $body='Dear Associate,<br><br>';
            $body.="Alternate part request is forwarded to your comments, Please provide your confirmation /Comments for below.<br />".$comments;
            $body.='<br>'.$click.'<br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($arrproperties->me_user).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            
            }
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==1){ 
                
                $update_array=array('delete1'=>'2');    
                $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
                
                $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to=$this->employeedetails->getMailId($arrproperties->me_user); 

                $subject="Material Master Alternate Part Request For User Confirmation rejected- ".$arrproperties->unit_no;
                $bcc="";
                $cc="mealternatepart@medha.com";
                $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                //$click=" Please click <a href='".base_url()."index.php/lom_alternate/alternatepartcomments/".$reqid."/".$emp_ncrpty."/'>here</a> to give the reply.</br>";
                $body='Dear Associate,<br><br>';
                $body.="Alternate part request user confirmation rejected please find the comments.<br />".$remarks[$i-1];
                $body.='<br>'.$click.'<br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);              
                
                $post_array=array('status'=>'0'); //print_r($post_array);
                $getFields_qry=$this->lom_alternate_model->hodupdate($post_array,$reqid[$i-1]);
                
                $insert_array=array('reqid'=>$reqid[$i-1],
                                    'comments'=>$remarks[$i-1],
                                    'assocaite'=>$this->session->userdata("user_id"),
                                    'status'=>'2',
                                    'date'=>date('Y-m-d-H:i:s')
                                    );
                 $insert_array = $this->security->xss_clean($insert_array);
                $this->lom_alternate_model->inserthistory($insert_array);
        
            }
        }
       redirect('inbox/lom_alternate/mmar_usercomments_db_approval');
    }
    
    function mmar_designer_db_approval(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getdesinerreplyapproval(); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;//print_r($getAdminList);
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
                //alternatepartcomments/".$reqid."/".$emp_ncrpty."  mmau_alternatepartcomments/".$reqid."/".$emp_ncrpty.       
            if($sub_list->hisstatus =='NC'){
                $screen="lom_alternate/designerinsertnew";
            }elseif($sub_list->hisstatus =='DC'){
                $screen="inbox/lom_alternate/mmar_designscreennew";
            }
                 
            $nav_tools['tr'].="<tr>
                <td><input type='hidden' id='isreject".$i."' name='isreject".$i."' value='0' />
                    <input type='hidden' id='hisstatus".$i."' name='hisstatus[]' value='".$sub_list->hisstatus."' />
                    <input type='hidden' id='id' name='id[]' value='".$sub_list->id."' />
                    <input type='hidden' id='reqid' name='reqid[]' value='".$sub_list->reqid."' />
                    <input type='radio' id='approve".$i."' name='approve".$i."' onchange='oncheck1(".$i.")' title='Approve'/>
                    <input type='radio' id='reject".$i."'  name='approve".$i."' onchange='oncheck2(".$i.")' title='Reject' />
                    <input type='radio' id='revert".$i."'  name='approve".$i."' onchange='oncheck3(".$i.")' title='Revert' />
                   <span style='display: none' id='spanshow".$i."' name='spanshow' ><textarea id='remarks".$i."' name='remarks[]' ></textarea></span></td>
                <td>$list->unit_no
                    <br />
                    <a href='".base_url()."index.php/".@$screen."/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."'>View</a>
                           
                <td>".$this->employeedetails->getName($list->me_user)."</td>
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                <td>".$this->employeedetails->getDept($list->empcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_designerhodapprove',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    
    function mmar_designscreennew(){
        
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
        
        $reqid=base64_decode(urldecode($this->uri->segment(4)));
        $nav_tools['id']=$this->uri->segment(6);
        $nav_tools['hodid']=$this->uri->segment(7);
        $nav_tools['hod_route']=$this->uri->segment(8);
        $getFields_qry=$this->lom_alternate_model->getrequest($reqid);
        // echo $this->db->last_query();exit;
        foreach($getFields_qry as $list)
        $nav_tools['tr_sub']='';$nav_tools['tr']='';
        
        $maintable=$this->lom_alternate_model->getlivelist($reqid);
        // echo $this->db->last_query();exit;
        $k=1;$comparisionsheet="";
        $extraarray=array();//print_r($maintable);exit;
        foreach($maintable as $maintr){ 
          if  ($maintr->field_id=='21'){
              $extraarray[$maintr->field_id]=$maintr->ext;
          }
          if  ($maintr->field_id=='33'){
            // echo "sd";exit;
              $extraarray[$maintr->field_id]=$maintr->ext;
          }

            $color=0;
            
                $ref_id=$maintr->ref_id;
            	if(!empty($maintr->field_id)){ //$feild=$this->lom_alternate_model->getalternatefields($maintr->field_id);
                    $feild=$this->lom_alternate_model->getnewalternatefields($maintr->field_id);
                    // echo $this->db->last_query();exit;
                    $color=$this->lom_alternate_model->getnewalternatefieldscolor($maintr->field_id);
                    $color_code="";
                    $no_ext=preg_replace('/[^.0-9]/','',$maintr->ext);
                    $no_alt=preg_replace('/[^.0-9]/','',$maintr->alt);
                    if($color =='1' && $no_ext == $no_alt && !empty($no_ext) && !empty($no_alt)){ if($maintr->parameterid==5211){ $s=5; }  $color_code="green"; }
                    elseif($color =='1' && $no_ext != $no_alt && !empty($no_ext) && !empty($no_alt)){ $color_code="red"; }
                    elseif($color =='2' && ($no_ext == $no_alt || $no_ext < $no_alt) && !empty($no_ext) && !empty($no_alt)){ $color_code="green"; }
                    elseif($color =='2' && ($no_ext > $no_alt) && !empty($no_ext) && !empty($no_alt)){ $color_code="red"; }
                    elseif($color =='3' && ($no_ext == $no_alt || $no_ext > $no_alt) && !empty($no_ext) && !empty($no_alt)){ $color_code="green"; }
                    elseif($color =='3' && ($no_ext < $no_alt) && !empty($no_ext) && !empty($no_alt)){ $color_code="red"; }

                }else{ $feild=$maintr->field_name; }
                
                if($maintr->field_id>='23' && $maintr->field_id<'34'){ $extraarray[$maintr->field_id]=$maintr->ext;}
                elseif($maintr->field_id=='20' || $maintr->field_id=='21'){ $ext="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$maintr->ext." ' >Attachment</a>"; if(empty($maintr->field_id)){ $ext="";} }
                elseif($maintr->field_id=='22'){ if($maintr->ext=='0'){ $ext="NO"; }else{ $ext="YES";} }
                elseif($maintr->field_id=='39'){ $extraarray[$maintr->field_id]=$maintr->ext;   }
                 elseif($maintr->field_id=='21')
                 { //echo "34";exit;
                    $extraarray[$maintr->field_id]=$maintr->ext;   }
                else{ $ext=$maintr->ext;}
                if(($maintr->field_id<'23' ||  $maintr->field_id>'34') && $maintr->field_id      !='39'){
                        $ref_id=$maintr->ref_id;
                        //if($maintr->field_id =='20'){ echo $maintr->ext;}
                        $nav_tools['tr'].="<tr>
                                            <td>".$k."</td>
                                            <td>".$feild."</td>
                                            <td>".$maintr->uom."</td>
                                            <td>".$ext."</td>
                                            <td>".$maintr->alt."</td>
                                            <td>".$maintr->remarks."</td>
                                            <td style='background-color: ".@$color_code.";'></td>
                    
                                            </tr>";
                            $k++;
                }
                
            /*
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
                }*/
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
        // echo $extraarray['21']; exit;  
        //print_r($extraarray);
        $nav_tools['meattach']="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$extraarray['39']." ' >Attachment</a>";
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
        $nav_tools['compatibleatta']="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$extraarray['33']." ' >Attachment</a>";
        $nav_tools['ref_id']=$ref_id;
        $nav_tools['reqid']=$reqid;//$list->mcode
        $nav_tools['mcode']=$list->mcode;
        $nav_tools['mdesc']=$list->mdesc;
        $nav_tools['unit_no']=$list->unit_no;
        $nav_tools['attachment']="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentdwn/".$extraarray['21']." ' >Attachment</a>";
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
        
        $t=0;$nav_tools['disigner_status']="";
        if(!empty($list->designer)){ $t=1;$li_designer=explode(',',$list->designer);
            foreach($li_designer as $li_list){
                
                $nav_tools['disigner_status'].="<tr>
                    <td>".$t."</td> 
                    <td>".$this->employeedetails->getName($li_list)."</td>
                    </tr>";$t++;
                }
        }
        
        
       if($this->session->userdata("user_id")!=''){
            $this->load->view('inbox/lom_mmar_new_designscreenapproval',$nav_tools);
        }
        else{
            $this->load->view('error');
        }
        $this->load->view('footer'); 
    }
    function designhodupdate(){ //echo 'hello';exit();
        //getting post values 
        // print_r($_POST);exit;
        $id=$this->input->post('id');
        $remarks=$this->input->post('remarks');
        $reqid=$this->input->post('reqid');
        $hisstatus=$this->input->post('hisstatus');
        //print_r($id);
        
        //print_r($slno);
        for($i=1;$i<=count($id);$i++){ 
            //$list=$this->lommodel->getNtryDetails($reqid[$i-1]);//print_r($list);
            //$createdby=$list['createdby'];
            //$hod=$list['hod'];
            
            $arrlisr=$this->lom_alternate_model->getrequest($reqid[$i-1]);    
            foreach($arrlisr as $arrproperties);
            
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==0){
            // echo "demo";exit; 
            
            $update_array=array('delete1'=>'0');   //print_r($update_array); 
            $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
            
            $this->lom_alternate_model->updatebymehisdesigner($update_array,$reqid[$i-1]);
            
            $comments=$this->lom_alternate_model->getlatesthistory($arrproperties->reqid);
            
                    $mailtodesigner=array();$mailccteam=array();
                            $designer=explode(',',$arrproperties->designer); 
                            if(!empty($designer)){
                                for($d=0;$d<count($designer);$d++){
                                    array_push($mailtodesigner,$this->employeedetails->getMailId($designer[$d]));
                                    $getmail_qry=$this->lom_alternate_model->mmardesignermailids($designer[$d]);
                                    foreach($getmail_qry as $getmail_qrylist){
                                        if(!empty($getmail_qrylist->mail_id)){
                                        array_push($mailccteam,$getmail_qrylist->mail_id); 
                                        }   
                                    }
                                }
                            } 
                            $multi_designer=join(',', array_unique($mailtodesigner));
                            $multi_mailccteam=join(',', array_unique($mailccteam));
                    $from=$this->employeedetails->getMailId($arrproperties->me_user);
                    $to=$multi_designer;
                    //,upender_m@medha.com$to="srikanth_p@medha.com";
                    //$cc=$this->employeedetails->getMailId($arrproperties->empcode); 
                    
                    //$from="srikanth_p@medha.com,upender_m@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $cc="mealternatepart@medha.com".",".$this->employeedetails->getMailId($arrproperties->empcode).",".$this->employeedetails->getMailId('903266').",".$multi_mailccteam;
                    //$cc="karunajyothip@medha.com";
                    $subject="Material Master Alternate Part Request For Approval - ".$arrproperties->unit_no;
                    $bcc="";
                    $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                    //$click=" Please click <a href='".base_url()."index.php/lom_alternate/mmar_designscreen/".$reqid."/".$unit_no."/session'>here</a> to give the reply.</br>";
                    $body='Dear Associate,<br><br>';
                    $body.="Alternate part identified,comparision details forwarded to you for approval, Please provide your confirmation /Comments for suggested part below item";
                    $body.='<br><br><table border="1" cellpadding="0" cellspacing="0"><tr style="background-color: #e3e3e3;"><th>Request Number</th><th>Code</th><th>Description</th><th>Reason for Alternate part</th></tr>';
                    $body.='<tr><td>'.$arrproperties->unit_no.'</td>
                            <td>'.$arrproperties->mcode.'</td>
                            <td>'.$arrproperties->mdesc.'</td>
                            <td>'.$this->lom_alternate_model->getSelectionValue($arrproperties->category).'</td></tr></table>';
                    $body.='<br>'.$click.'<br>Regards,<br>';//$body.='<br>Regards,<br>';//
                    $body.='<em>'.$this->employeedetails->getName($arrproperties->empcode).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    if($hisstatus[$i-1] =='DC'){ $this->utilities->sendingmail($mailArray); }		
                    unset($to,$cc,$bcc,$subject,$body);
                    
                    $from=$this->employeedetails->getMailId($arrproperties->me_user);
                    $to=$multi_designer;//$to="srikanth_p@medha.com,upender_m@medha.com";
                    //$cc=$this->employeedetails->getMailId($arrproperties->empcode); 
                    
                    //$from="srikanth_p@medha.com,upender_m@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $cc="mealternatepart@medha.com".",".$this->employeedetails->getMailId($arrproperties->empcode).",".$multi_mailccteam;
                    //$cc="karunajyothip@medha.com";
                    $subject="Material Master Alternate Part Request For Alternate Part Is Not Found - ".$arrproperties->unit_no;
                    $bcc="";
                    $click="Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                    $body='Dear Associate,<br><br>';
                    $body.="Tried in all  possible sources, Alternate part not found details forwarded to you for approval, Please provide your confirmation to proceed with single source or suggested any equialent part / make below item.";
                    $body.='<br><br><table border="1" cellpadding="0" cellspacing="0"><tr style="background-color: #e3e3e3;"><th>Request Number</th><th>Code</th><th>Description</th><th>Reason for Alternate part</th><!--<th>Existing Part No</th><th>Existing Make</th><th>remarks by ME</th>--></tr>';
                    $body.='<tr><td>'.$arrproperties->unit_no.'</td>
                            <td>'.$arrproperties->mcode.'</td>
                            <td>'.$arrproperties->mdesc.'</td>
                            <td>'.$this->lom_alternate_model->getSelectionValue($arrproperties->category).'</td>
                            <!--<td>'.$arrproperties->existing.'</td>
                            <td>'.$arrproperties->suggested.'</td>-->    </tr></table>';
                    $body.='<br>'.$click.'<br>Regards,<br>';
                    $body.='<em>'.$this->employeedetails->getName($arrproperties->me_user).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    if($hisstatus[$i-1] =='NC'){ $this->utilities->sendingmail($mailArray); }		
                    unset($to,$cc,$bcc,$subject,$body);
            
            }
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==1){ 
                // echo "demo 1";exit;
                
                
                $update_array=array('delete1'=>'1');    
                $this->lom_alternate_model->updatebymehisdesigner($update_array,$reqid[$i-1]);
                
                $update_array=array('delete1'=>'0');    
                $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
                
                $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to=$this->employeedetails->getMailId($arrproperties->me_user); 

                //$from="srikanth_p@medha.com";   
                //$to="srikanth_p@medha.com";
                $subject="Material Master Alternate Part Request For Designer Confirmation rejected- ".$arrproperties->unit_no;
                $bcc="";
                //$cc="";
                $cc="mealternatepart@medha.com";
                //$click=" Please click <a href='".base_url()."index.php/lom_alternate/alternatepartcomments/".$reqid."/".$emp_ncrpty."/'>here</a> to give the reply.</br>";
                $body='Dear Associate,<br><br>';
                $body.="Alternate part request Designer confirmation rejected please find the comments.<br />".$remarks[$i-1];
                $body.='<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);
                
                
                $post_array=array('status'=>'0','designer'=>''); //print_r($post_array);
                $getFields_qry=$this->lom_alternate_model->hodupdate($post_array,$reqid[$i-1]);
                
                $insert_array=array('reqid'=>$reqid[$i-1],
                                    'comments'=>$remarks[$i-1],
                                    'assocaite'=>$this->session->userdata("user_id"),
                                    'status'=>2,
                                    'date'=>date('Y-m-d-H:i:s')
                                    );
                 $insert_array = $this->security->xss_clean($insert_array);
                $this->lom_alternate_model->inserthistory($insert_array);
        
            }
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==2){ 
                // echo "demo 2";exit;
                
                $update_array=array('delete1'=>'1');    
                $this->lom_alternate_model->updatebymehisdesigner($update_array,$reqid[$i-1]);
                
                $update_array=array('delete1'=>'0');    
                $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
                
                $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to=$this->employeedetails->getMailId($arrproperties->me_user); 

                //$from="srikanth_p@medha.com";   
                //$to="srikanth_p@medha.com";
                $subject="Material Master Alternate Part Request For Designer Confirmation reverted- ".$arrproperties->unit_no;
                $bcc=$this->employeedetails->getMailId('903916');
                //$cc="";
                $cc="mealternatepart@medha.com";
                $click=" Please click <a href='".base_url()."index.php/lom_alternate/lom_mmar_save/".$reqid[$i-1]."'>here</a> to give the reply.</br>";
                $body='Dear Associate,<br><br>';
                $body.="Alternate part request Designer confirmation reverted please find the comments.<br />".$remarks[$i-1];
                $body.=$click.'<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);
                
                
                $post_array=array('status'=>'0','designer'=>''); //print_r($post_array);
                $getFields_qry=$this->lom_alternate_model->hodupdate($post_array,$reqid[$i-1]);
                
                $insert_array=array('reqid'=>$reqid[$i-1],
                                    'comments'=>$remarks[$i-1],
                                    'assocaite'=>$this->session->userdata("user_id"),
                                    'status'=>2,
                                    'date'=>date('Y-m-d-H:i:s')
                                    );
                 $insert_array = $this->security->xss_clean($insert_array);
                $this->lom_alternate_model->inserthistory($insert_array);
        
            }
        }
       redirect('inbox/lom_alternate/mmar_designer_db_approval');
    }
    function mmau_designer_db_approval(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getdesinerreplyapprovalmmau(); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
                //alternatepartcomments/".$reqid."/".$emp_ncrpty."  mmau_alternatepartcomments/".$reqid."/".$emp_ncrpty.       
                
            $nav_tools['tr'].="<tr>
                <td><input type='hidden' id='isreject".$i."' name='isreject".$i."' value='0' />
                    <input type='hidden' id='id' name='id[]' value='".$sub_list->id."' />
                    <input type='hidden' id='reqid' name='reqid[]' value='".$sub_list->reqid."' />
                        <input type='radio' id='approve".$i."' name='approve".$i."' onchange='oncheck1(".$i.")' />
                    <input type='radio' id='reject".$i."'  name='approve".$i."' onchange='oncheck2(".$i.")' />
                   <span style='display: none' id='spanshow".$i."' name='spanshow' ><textarea id='remarks".$i."' name='remarks[]' ></textarea></span></td>
                <td>$list->unit_no
                    <br />
                    <a href='".base_url()."index.php/inbox/lom_alternate/mmau_designscreennew/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."'>View</a>
                           
                <td>".$this->employeedetails->getName($list->me_user)."</td>
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                <td>".$this->employeedetails->getDept($list->empcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_designerhodapprovemmau',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
        }
        
    function mmau_designscreennew(){
        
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
        
        $reqid=base64_decode(urldecode($this->uri->segment(4)));
        $nav_tools['id']=$this->uri->segment(6);
        $nav_tools['hodid']=$this->uri->segment(7);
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
        $k=1;$comparisionsheet="";$meat="NA";
        $extraarray=array();//print_r($maintable);
        foreach($maintable as $maintr){
            $ref_id=$maintr->ref_id;
            	if(!empty($maintr->field_id)){ $feild=$this->lom_alternate_model->getalternatefields($maintr->field_id);}else{ $feild=$maintr->field_name; }
               
                if($maintr->field_id>='23' && $maintr->field_id<'33'){ $extraarray[$maintr->field_id]=$maintr->ext; }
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

                if($maintr->field_id=='39'){  $meat="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$maintr->ext." ' > Attachment</a>";  }
        }
        $Parame_data_exis=$this->lom_alternate_model->getArraytable('lom_alternate_parameters',' and `reqid`="'.$reqid.'" and `field_id` IN(20,21,22) and `live`="1" order by `parameterid`');
        $nav_tools['paramtr']=""; $j=1;
        foreach($Parame_data_exis as $pdtr){
            $feildname=$this->lom_alternate_model->getalternatefields($pdtr->field_id);
            if($pdtr->field_id=='20'){ 
                if(!empty($pdtr->ext)){ 
                    $f1="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$pdtr->ext."'>Attachment</a>"; 
                }else{ 
                    $f1="-";
                } 
            }elseif($pdtr->field_id=='21'){ 
                $f1="<a href='".base_url()."/index.php/inbox/lom_alternate/attachmentmmau/".$pdtr->ext."'>Attachment</a>"; 
            }elseif($pdtr->field_id=='22'){
                if($pdtr->ext=='0'){ 
                    $f1="NO"; 
                }else{ 
                    $f1="YES";
                } 
            }
            $nav_tools['paramtr'].= "<tr>
                    <td>".$j."</td>
                    <td colspan='3'>".$feildname."</td>
                    <td colspan='2'>".$f1."</td>   
                </tr>";
            $j++;
        }
        
       $nav_tools['meattach']=$meat;
        // exit;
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
        
        $t=0;$nav_tools['disigner_status']="";
        if(!empty($list->designer)){ $t=1;$li_designer=explode(',',$list->designer);
            foreach($li_designer as $li_list){
                
                $nav_tools['disigner_status'].="<tr>
                    <td>".$t."</td> 
                    <td>".$this->employeedetails->getName($li_list)."</td>
                    </tr>";$t++;
                }
        }
        $nav_tools['confirm']='0';
        if($this->session->userdata("user_id")!=''){
            $this->load->view('inbox/lom_mmau_designscreennew',$nav_tools);
        }
        else{
            $this->load->view('error');
        }
        
        $this->load->view('footer'); 
    }
    function designhodupdatemmau(){ //echo 'hello';exit();
        //getting post values 
        $id=$this->input->post('id');
        $remarks=$this->input->post('remarks');
        $reqid=$this->input->post('reqid');
        //print_r($id);
        
        //print_r($slno);
        for($i=1;$i<=count($id);$i++){ 
            //$list=$this->lommodel->getNtryDetails($reqid[$i-1]);//print_r($list);
            //$createdby=$list['createdby'];
            //$hod=$list['hod'];
            
            $arrlisr=$this->lom_alternate_model->getrequest($reqid[$i-1]);    
            foreach($arrlisr as $arrproperties);
            
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==0){ 
            
            $update_array=array('delete1'=>'0');   //print_r($update_array); 
            $mailtodesigner=array();
            $getdesignerlist= $this->lom_alternate_model->getdesigercode($reqid[$i-1]);
            foreach ($getdesignerlist as $associatecode) {
                array_push($mailtodesigner,$this->employeedetails->getMailId($associatecode->assocaite));
            }
             $multi_designer=join(',', array_unique($mailtodesigner));


            $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
            
            $this->lom_alternate_model->updatebymehisdesigner($update_array,$reqid[$i-1]);
            
            $comments=$this->lom_alternate_model->getlatesthistory($arrproperties->reqid);
            
                    // $mailtodesigner=array();
                    // $designer=explode(',',$arrproperties->designer); 
                    // if(!empty($designer)){
                    // for($d=0;$d<count($designer);$d++){
                    //     array_push($mailtodesigner,$this->employeedetails->getMailId($designer[$d]));
                    //     }
                    // }
                    // $multi_designer=join(',', array_unique($mailtodesigner));
                    $from=$this->employeedetails->getMailId($arrproperties->me_user);
                    $to=$multi_designer;
                    // print_r($to);exit;
                     
                    
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $subject="Material Master Alternate Part Updation Request For Approval - ".$arrproperties->unit_no;
                    $bcc="abhinayv@medha.com";
                    //$cc="";
                    $cc=$this->employeedetails->getMailId($arrproperties->empcode).",mealternatepart@medha.com,abhinayv@medha.com";
                    //$click=" Please click <a href='".base_url()."index.php/lom_alternate/mmau_designscreen/".$reqid."/".$unit_no."/session'>here</a> to give the reply.</br>";
                    $click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                    $body='Dear Associate,<br><br>';
                    $body.="Alternate part identified,comparision details forwarded to you for approval, Please provide your confirmation /Comments for suggested part below item";
                    $body.='<br><br><table border="1" cellpadding="0" cellspacing="0"><tr style="background-color: #e3e3e3;"><th>Request Number</th><th>Code</th><th>Description</th><th>Reason for Alternate part</th></tr>';
                    $body.='<tr><td>'.$arrproperties->unit_no.'</td>
                            <td>'.$arrproperties->mcode.'</td>
                            <td>'.$arrproperties->mdesc.'</td>
                            <td>'.$this->lom_alternate_model->getSelectionValue($arrproperties->category).'</td></tr></table>';
                    
                    $body.='<br>'.$click.'<br>Regards,<br>';
                    $body.='<em>'.$this->employeedetails->getName($arrproperties->me_user).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    $this->utilities->sendingmail($mailArray);		
                    unset($to,$cc,$bcc,$subject,$body);
            
            }
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==1){ 
                
                
                $update_array=array('delete1'=>'1');    
                $this->lom_alternate_model->updatebymehisdesigner($update_array,$reqid[$i-1]);
                
                $update_array=array('delete1'=>'0');    
                $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
                
                $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to=$this->employeedetails->getMailId($arrproperties->me_user); 

                //$from="srikanth_p@medha.com";   
                //$to="srikanth_p@medha.com";
                $subject="Material Master Alternate Part Updation Request For Designer Confirmation rejected- ".$arrproperties->unit_no;
                $bcc="";
                //$cc="";
                $cc="mealternatepart@medha.com";
                //$click=" Please click <a href='".base_url()."index.php/lom_alternate/alternatepartcomments/".$reqid."/".$emp_ncrpty."/'>here</a> to give the reply.</br>";
                $body='Dear Associate,<br><br>';
                $body.="Alternate part Updation request Designer confirmation rejected please find the comments.<br />".$remarks[$i-1];
                $body.='<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);
                
                
                $post_array=array('status'=>'0'); //print_r($post_array);
                $getFields_qry=$this->lom_alternate_model->hodupdate($post_array,$reqid[$i-1]);
                
                $insert_array=array('reqid'=>$reqid[$i-1],
                                    'comments'=>$remarks[$i-1],
                                    'assocaite'=>$this->session->userdata("user_id"),
                                    'status'=>2,
                                    'date'=>date('Y-m-d-H:i:s')
                                    );
                 $insert_array = $this->security->xss_clean($insert_array);
                $this->lom_alternate_model->inserthistory($insert_array);
        
            }
        }
       redirect('inbox/lom_alternate/mmau_designer_db_approval');
    }
    function mmar_designer_dashboard_listbyhod(){
    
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
        
           $getAdminList=$this->lom_alternate_model->getdesignerlisthod($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
           
           $p_days=$this->lom_alternate_model->getnoofcompleteddays(date('Y-m-d',strtotime($sub_list->timestamp)),date('Y-m-d'));
           if($p_days>3){ 
           
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
            
            if($list->typeofrequest=='2'){
                $filename="<a href='".base_url()."index.php/inbox/lom_alternate/mmar_designscreen/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."/1'>View</a>";
            }
            elseif($list->typeofrequest=='3'){
                $filename="<a href='".base_url()."index.php/inbox/lom_alternate/mmau_designscreen/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."/1'>View</a>";
            }
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no<br />".$filename."</td>        
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                <td>".$this->employeedetails->getName($sub_list->assocaite)."</td>        
                </tr>";
            
            $i++;
           }
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_designerviewhod',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function mmar_designer_dashboard_listbyhodnew(){
    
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
        
           $getAdminList=$this->lom_alternate_model->getdesignerlisthodnew($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
           
           $p_days=$this->lom_alternate_model->getnoofcompleteddays(date('Y-m-d',strtotime($sub_list->timestamp)),date('Y-m-d'));
           //if($p_days>3){ 
           
            $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
            foreach($getFields_qry as $list);
            //if($list->typeofrequest=='2'){
            $filename="";
            if($list->typeofrequest=='2'){
                //$filename="<a href='".base_url()."index.php/inbox/lom_alternate/mmar_designscreennew/".$list->reqid."/".$list->unit_no."/".$sub_list->id."/1/2'>View</a>";
                if($sub_list->status=='DA'){
                    $filename="<a href='".base_url()."index.php/inbox/lom_alternate/mmar_designscreennew/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."/1'>View</a>";
                }
                elseif($sub_list->status=='DL'){
                    $filename="<a href='".base_url()."index.php/lom_alternate/designerinsertnew/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."/1'>View</a>";
                }
            }
            elseif($list->typeofrequest=='3'){
                $filename="<a href='".base_url()."index.php/inbox/lom_alternate/mmau_designscreennew/".urlencode(base64_encode($list->reqid))."/".$list->unit_no."/".$sub_list->id."/1'>View</a>";
            }
            $nav_tools['tr'].="<tr>
                <td>$list->unit_no<br />".$filename."</td>        
                <td>".$list->mcode."</td>
                <td>".$this->utilities->getShortText($list->mcode)."</td>  
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>
                </tr>";
            
            $i++;
           //}
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_designerviewhodnew',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function mmar_feedback(){
    
    $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getmmaruserfeedback($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;
           $i=1;$nav_tools['tr']='';
       foreach($getAdminList as $sub_list)
        {
            $checkforthreedays = date('Y-m-d',strtotime($this->lom_alternate_model->getSingleValue('lom_alternate_history',' and `assocaite`="'.$sub_list->assocaite.'" and `reqid`="'.$sub_list->reqid.'" and `status`="1"','date')));
            $threedays = date('Y-m-d', strtotime($checkforthreedays. ' + 3 days'));
            $todaydt = date('Y-m-d');
            
            // echo $threedays;
            if($threedays>$todaydt){
                $getFields_qry=$this->lom_alternate_model->getrequest($sub_list->reqid);
                foreach($getFields_qry as $list);
                $getFields_his=$this->lom_alternate_model->gethisDetails('1',$sub_list->reqid);
                foreach($getFields_his as $getFields_hisl);
                $nav_tools['tr'].="<tr>
                    <td><input type='hidden' id='isreject".$i."' name='isreject".$i."' value='0' />
                        <input type='hidden' id='id' name='id[]' value='".$sub_list->id."' />
                        <input type='hidden' id='reqid' name='reqid[]' value='".$sub_list->reqid."' />
                            <input type='radio' id='approve".$i."' name='approve".$i."' onchange='oncheck1(".$i.")' />
                        <input type='radio' id='reject".$i."'  name='approve".$i."' onchange='oncheck2(".$i.")' />
                       <span style='display: none' id='spanshow".$i."' name='spanshow' ><textarea id='remarks".$i."' name='remarks[]' ></textarea></span></td>
                    <td>".$list->unit_no."</td>
                    <td>".$list->mcode."</td>
                    <td>".$list->mdesc."</td>
                    <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>
                    <td>".$getFields_hisl->comments."</td>    
                    </tr>";
                
                $i++;
            }
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_userfeedback',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    
    function feedbackupdate(){ //echo 'hello';exit();

    //print_r($_POST);exit;
        //getting post values 
        $id=$this->input->post('id');
        $remarks=$this->input->post('remarks');
        $reqid=$this->input->post('reqid');
        
        
        //print_r($slno);
        for($i=1;$i<=count($id);$i++){ 
            //$list=$this->lommodel->getNtryDetails($reqid[$i-1]);//print_r($list);
            //$createdby=$list['createdby'];
            //$hod=$list['hod'];
            
            $arrlisr=$this->lom_alternate_model->getrequest($reqid[$i-1]);    
            foreach($arrlisr as $arrproperties);
            
            $getFields_his=$this->lom_alternate_model->gethisDetails('1',$arrproperties->reqid);
            foreach($getFields_his as $getFields_hisl);
                    
            
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==0){ 
                
                $update_array=array('status'=>'40',
                                    'date'=>date('Y-m-d-H:i:s'));    
                $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
            
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));;
                    
                    
                    //$from="srikanth_p@medha.com";   
                    $to="mealternatepart@medha.com";
                    $subject="Material Master Alternate Part Request Is Completed - ".$arrproperties->unit_no." - ".$arrproperties->mcode;
                    $bcc="";
                    $cc="";
                    //$cc=$this->employeedetails->getMailId($arrproperties->empcode).",mealternatepart@medha.com";
                    $body='Dear Associate,<br><br>';
                    $body.="Against Materials team feedback Material Master Alternate Part Request is Completed.";
                    $body.='<br><br><table border="1" cellpadding="0" cellspacing="0"><tr style="background-color: #e3e3e3;"><th>Request Number</th><th>Code</th><th>Description</th><th>Reason for Alternate part</th><th>Conclusion by ME</th></tr>';
                    $body.='<tr><td>'.$arrproperties->unit_no.'</td>
                            <td>'.$arrproperties->mcode.'</td>
                            <td>'.$arrproperties->mdesc.'</td>
                            <td>'.$this->lom_alternate_model->getSelectionValue($arrproperties->category).'</td>
                            <td>'.$getFields_hisl->comments.'</td></tr></table>';
                    
                    $body.='<br><br>Regards,<br>';
                    $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    $this->utilities->sendingmail($mailArray);		
                    unset($to,$cc,$bcc,$subject,$body);
            }
            if($this->input->post('approve'.$i) =='on' && $this->input->post('isreject'.$i)==1){ 
                
                $update_array=array('status'=>'39',
                                    'comments'=>$remarks[$i-1],
                                    'date'=>date('Y-m-d-H:i:s'));   
                  $update_array = $this->security->xss_clean($update_array); 
                $this->lom_alternate_model->updatebymehis($update_array,$id[$i-1]);
                
                
                
                
                $post_array=array('status'=>'0','designer'=>'0','actionone'=>'0','actiontwo'=>'0','actionthree'=>'0','actionfour'=>'0','actionfive'=>'0','actionsix'=>'0'); //print_r($post_array);
                $getFields_qry=$this->lom_alternate_model->hodupdate($post_array,$reqid[$i-1]);
                
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    //$to=$this->employeedetails->getMailId($this->session->userdata("user_id"));;
                    
                    
                    //$from="srikanth_p@medha.com";   
                    $to="mealternatepart@medha.com";
                    $subject="Material Master Alternate Part Request Is Not Accepted to Complete - ".$arrproperties->unit_no." - ".$arrproperties->mcode;
                    $bcc="";
                    $cc="";
                    //$cc=$this->employeedetails->getMailId($arrproperties->empcode).",mealternatepart@medha.com";
                    $body='Dear Associate,<br><br>';
                    $body.="Against Materials team feedback Material Master Alternate Part Request is Not accepted to Complete.";
                    $body.='<br><br><table border="1" cellpadding="0" cellspacing="0"><tr style="background-color: #e3e3e3;"><th>Request Number</th><th>Code</th><th>Description</th><th>Reason for Alternate part</th><th>Conclusion by ME</th><th>User Feedback</th></tr>';
                    $body.='<tr><td>'.$arrproperties->unit_no.'</td>
                            <td>'.$arrproperties->mcode.'</td>
                            <td>'.$arrproperties->mdesc.'</td>
                            <td>'.$this->lom_alternate_model->getSelectionValue($arrproperties->category).'</td>
                            <td>'.$getFields_hisl->comments.'</td><td>'.$remarks[$i-1].'</td></tr></table>';
                    
                    $body.='<br><br>Regards,<br>';
                    $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    $this->utilities->sendingmail($mailArray);		
                    unset($to,$cc,$bcc,$subject,$body);
                
                
            }
        }
       redirect('inbox/lom_alternate/mmar_feedback');
    }
    function pcn_designer(){
    
     $data['title']="LOM LIST";
        //$empcode=$this->employeedetails->getEmpcodeFromMd5($this->uri->segment(3));
        $empcode=$this->session->userdata("user_id");
        //$emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $emp_ncrpty=$this->employeedetails->getMd5FromEmp($empcode);
        $titleData['title']="LOM LIST";
        $this->load->view('title',$titleData);
        //$empcode="902165";
          $getAdminList=$this->lom_alternate_model->getdesinerpcnapproval($empcode); //to get all records under HOD  from db
          $nav_tools['hod']=$empcode;//print_r($getAdminList);
           $i=1;$nav_tools['tr']='';
       echo $this->db->last_query();
       foreach($getAdminList as $sub_list)
        {
            
            $getFields_qry=$this->lom_alternate_model->getunitnopcn($sub_list->reqid);
            foreach($getFields_qry as $list);
                
            $nav_tools['tr'].="<tr>
                <td>$list->index_no
                    <br />
                    <a href='".base_url()."index.php/lom_material_change/lom_pcn_designer/".$list->reqid."/".$sub_list->id."'>View</a>
                       
                <td>".$this->employeedetails->getName($list->empcode)."</td>
                  <td>".    date('d-m-Y H:i:s', strtotime($list->date)) ."</td>  
                <td>".$list->existing."</td>  
                 <td>".$list->mcode."</td>   
                  <td>".$this->utilities->getShortText($list->mcode)."</td> 
                <td>".$this->lom_alternate_model->getSelectionValue($list->category)."</td>        
                </tr>";
            
            $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_pcn_designer',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }
    //}
     $this->load->view('footer');
    }
    function deginer_pcn_comments(){
     // echo 'hello';exit();
        //getting post values 
        $id=$this->input->post('id');
        $designer_comments=$this->input->post('designer_comments');
        $reqid=$this->input->post('reqid');
        $unit_no=$this->input->post('unit_no');
        
            
            $arrlisr=$this->lom_alternate_model->getunitnopcn($reqid);    
            foreach($arrlisr as $arrproperties);
            $cat_n=explode(',',$arrproperties->category); $cat_array=array();       
            for($a=0;$a<count($cat_n);$a++){ array_push($cat_array,$this->lom_alternate_model->getSelectionValue($cat_n[$a])); }          
            
            $array_new=array('status'=>0);
            $this->lom_alternate_model->pcnupdate($array_new,$reqid);    
            
            if($this->input->post('acc_rej') =='1'){ 
                
                $update_array=array('comments'=>$designer_comments,'live'=>1,
                                    'date'=>date('Y-m-d-H:i:s'));   
                     $update_array = $this->security->xss_clean($update_array);                 
                $this->lom_alternate_model->updatebypcnmehis($update_array,$id);
            
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to=$this->employeedetails->getMailId($arrproperties->me_user);
                    
                    
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $subject="Product change Notification from  ".$arrproperties->existing." Against ".join(',',$cat_array)." Category is Approved"." - ".$arrproperties->index_no;
                    $bcc="";
                    $cc="mealternatepart@medha.com";
                    //$cc=$this->employeedetails->getMailId($arrproperties->empcode).",mealternatepart@medha.com";
                    $body='Dear Associate,<br><br>';
                    $body.="Your material master PCN request is Approved."."<br/><b>".$designer_comments."</b>";
                    
                    
                    $body.='<br><br>Regards,<br>';
                    $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    $this->utilities->sendingmail($mailArray);		
                    unset($to,$cc,$bcc,$subject,$body);
            }
            if($this->input->post('acc_rej') =='2'){ 
                
                 $update_array=array('comments'=>$designer_comments,'live'=>1,
                                    'date'=>date('Y-m-d-H:i:s')); 
                    $update_array = $this->security->xss_clean($update_array);                    
                $this->lom_alternate_model->updatebypcnmehis($update_array,$id);
                
                    $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                    $to=$this->employeedetails->getMailId($arrproperties->me_user);
                    
                    
                    //$from="srikanth_p@medha.com";   
                    //$to="srikanth_p@medha.com";
                    $subject="Product change Notification from  ".$arrproperties->existing." Against ".join(',',$cat_array)." Category is Rejected"." - ".$arrproperties->index_no;
                    $bcc="";
                    $cc="mealternatepart@medha.com";
                    //$cc=$this->employeedetails->getMailId($arrproperties->empcode).",mealternatepart@medha.com";
                    $body='Dear Associate,<br><br>';
                    $body.="Your material master PCN request is Rejected."."<br/><b>".$designer_comments."</b>";
                    
                    
                    $body.='<br><br>Regards,<br>';
                    $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                    $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    //print_r($mailArray);
                    $this->utilities->sendingmail($mailArray);		
                    unset($to,$cc,$bcc,$subject,$body);
                
                
            }
       redirect('inbox/lom_alternate/pcn_designer');
    }

     function lommaterialconfir(){
        $data['title']="Material LIST";    
        $empcode=$this->session->userdata("user_id");
   
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
   
        $titleData['title']="Material confirmation List";
        $this->load->view('title',$titleData);

          $getList=$this->lom_alternate_model->getmaterialconformation($empcode); 
          echo $this->db->last_query();exit;
          
           $i=1;
           $nav_tools['tr']='';
        foreach($getList as $list)
        {     
            $mat_code= $this->lom_alternate_model->getcolumn('lom_alternate',' and `reqid`="'.$list->reqid.'"','mcode');
            $desc = $this->utilities->getShortText($mat_code);
            $me_usr= $this->lom_alternate_model->getcolumn('lom_alternate',' and `reqid`="'.$list->reqid.'"','me_user');
            $unit_no= $this->lom_alternate_model->getcolumn('lom_alternate',' and `reqid`="'.$list->reqid.'"','unit_no');
            $cat = $this->lom_alternate_model->getcolumn('lom_alternate',' and `reqid`="'.$list->reqid.'"','category');
                $nav_tools['tr'].="<tr>
                                    <td>".$unit_no."<br/><a href='".base_url()."index.php/lom_alternate/actionmmarnew/".urlencode(base64_encode($list->reqid))."/".$unit_no."/".$list->id."'>View</a>                           
                                    <td>".$mat_code."</td>
                                    <td>".$desc."</td>                                    
                                    <td>".$this->employeedetails->getName($me_usr)."</td> 
                                    <td>".$this->lom_alternate_model->getSelectionValue($cat)."</td> 
                                    <td>".$me_usr."</td>      
                                  </tr>";               
                $i++;
        } 
        if($empcode !=''){
            $this->load->view('inbox/lom_alternate_materialconfirm',$nav_tools);
        }else{
            $this->load->view('error');
        }
        $this->load->view('footer');
    }

     function marktng_teamconfirmation(){

        $data['title']="LOM ALTERNATE LIST";
     
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $titleData['title']="LOM ALTERNATE LIST";
        $this->load->view('title',$titleData);
        $marktnglist = $this->lom_alternate_model->getmarktnglist($empcode);
         $j=1;
         $nav_tools['tr']='';
         foreach($marktnglist as $list)
        {          
            $mcode=$this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','mcode');   
            $proj=$this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','project'); 
            $historyArr=$this->lom_alternate_model->gethisDetails('marktngconfm',$list->reqid);
            $meuser = $this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','me_user');            
            $unitno=$this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','unit_no');
            foreach($historyArr as $historyArr_list)
                $comments=$historyArr_list->comments;
            $nav_tools['tr'].=  "<tr>
                                    <td>".$unitno."<input type='hidden' id='reqid".$j."' name='reqid[]' value='".$list->reqid."'/><input type='hidden' id='uniqreqid".$j."' name='uniqreqid".$j."' value='".$list->reqid."'/></td>        
                                    <td>".$this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','mcode')."</td>
                                    <td>".$this->utilities->getShortText($mcode)."</td>
                                    <td>".$this->lom_alternate_model->getProductCode($proj)."</td>  
                                    <td>".$this->employeedetails->getName($meuser)."<input type='hidden' name='me_user".$j."' value='".$this->employeedetails->getName($meuser)."'></td>
                                    <td>".$comments."</td> 
                                    <td>".date('d-m-Y',strtotime($list->date))."</td>        
                                    <td><textarea name='marketing_comments".$j."' id='marketing_comments".$j."'></textarea></td>
                                    <td><input type='text' name='marketng_date".$j."' id='marketng_date".$j."'></td>
                                </tr>
                                <script> 
                                    $('#marketng_date".$j."').kendoDatePicker({'format': 'dd-MM-yyyy'});
                                </script>";
            
            $j++;
        } 


        if($empcode !=''){
            $this->load->view('inbox/lom_alternate_marktng_confirmtn',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }

        $this->load->view('footer');
    }
    function marktng_confirmation_save(){
        $reqid=$this->input->post('reqid');
      
        for($i=0;$i<count($reqid);$i++){
           $marketing_comments = $this->input->post('marketing_comments'.($i+1));
           $me_user=$this->input->post('me_user'.($i+1));
           $uniqreqid=$this->input->post('uniqreqid'.($i+1)); 
           $mrktgdt = date('Y-m-d',strtotime($this->input->post('marketng_date'.($i+1))));

            if(!empty($marketing_comments)){
                $arrlisr=$this->lom_alternate_model->getrequest($uniqreqid);  
              
                foreach($arrlisr as $arrproperties)
        
                $post_array=array('status'=>'0','actiontwo'=>'1','draft'=>'0','comparisan_category'=>'0'); //print_r($post_array);
                $getFields_qry=$this->lom_alternate_model->updatebyme($post_array,$arrproperties->unit_no,$uniqreqid);        
                
                // $post_arraynew=array('designer'=>$arrproperties->designer.",".$this->session->userdata("user_id")); //print_r($post_arraynew);
                // $getFields_qry=$this->lom_alternate_model->updatebyme($post_arraynew,$arrproperties->unit_no,$uniqreqid);
                           
                $insert_array=array('reqid'=>$uniqreqid,                                     
                                     'status'=>'marktngreply',
                                     'comments'=>$marketing_comments,
                                     'assocaite'=>$this->session->userdata("user_id"),
                                     'live'=>'1',
                                     'date'=>date('Y-m-d h:i:s'),
                                     'marketng_date'=>$mrktgdt
                                    );
                  $insert_array = $this->security->xss_clean($insert_array);
                 $this->lom_alternate_model->inserthistory($insert_array);

                 $update_arry =array('live'=>'1');
                 $this->lom_alternate_model->updateData('lom_alternate_history',$update_arry,array('assocaite'=>$this->session->userdata("user_id"),'status'=>'marktngdisplay','reqid'=>$uniqreqid));

            $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
            //$to=$this->employeedetails->getMailId($me_user);
            $to="mealternatepart@medha.com";
               
            $subject="Marketing Confirmation for Material Master Alternate Part Request No".$arrproperties->unit_no;
            $bcc=$this->employeedetails->getMailId('907405');
            // $cc="mealternatepart@medha.com".",".$this->employeedetails->getMailId($arrproperties->empcode);
            $cc=$from;
          
            $body='Dear Associate,<br><br>';
            $body.="Confirmation for your material master alternate part request";


             $body.='<br><table border="1" cellpadding="0" cellspacing="0"><tr style="background-color: #e3e3e3;"><th>Request Number</th><th>Code</th><th>Description</th><th>Reason for Alternate part</th><th>Comments by marketing</th><th>Expected Date</th></tr>';
                    $body.='<tr><td>'.$arrproperties->unit_no.'</td>
                            <td>'.$arrproperties->mcode.'</td>
                            <td>'.$arrproperties->mdesc.'</td>
                            <td>'.$this->lom_alternate_model->getSelectionValue($arrproperties->category).'</td>
                            <td>'.$marketing_comments.'</td>
                            <td>'.date('d-m-Y',strtotime($this->input->post('marketng_date'.($i+1)))).'</td></tr></table>';

            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
              $this->utilities->sendingmail($mailArray);      
              unset($to,$cc,$bcc,$subject,$body);
             }
        }      
            redirect('inbox/lom_alternate/marktng_teamconfirmation');
    }
     function designer_teamconfirmation(){
        $data['title']="LOM ALTERNATE LIST";
     
        $empcode=$this->session->userdata("user_id");
        $data['empcode']=$empcode;
        $data['employeedetails']=$this->employeedetails->getEmployeeName($empcode);
        $data['empDept']=  $this->employeedetails->getDept($empcode);
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $this->load->view('header',$data);
        $titleData['title']="LOM ALTERNATE LIST";
        $this->load->view('title',$titleData);
        $designer_list = $this->lom_alternate_model->getdesigner_list($empcode);
        // print_r($designer_list);exit;
         $j=1;
         $nav_tools['tr']='';
         foreach($designer_list as $list)
        {          
            $mcode=$this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','mcode');
            $mdesc=$this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','mdesc');    
            $proj=$this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','project'); 
            $historyArr=$this->lom_alternate_model->gethisDetails('106',$list->reqid);
            $getlom_alt=$this->lom_alternate_model->get_row_data($list->reqid);
            $unitno=$this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','unit_no');


            foreach ($getlom_alt as $row) {
             $nav_tools['tr'].="<tr style='height:300px'><td>".$this->employeedetails->getName($row->empcode)."</td>
             
             <td>".$mcode."</td>
             <td>".$mdesc."</td>
             <td>".$this->lom_alternate_model->getProductCode($proj)."</td>
             <td>".$this->lom_alternate_model->getSelectionValue($row->category)."</td>
             <td>".$row->reason."</td> ";
            }
             $subtrArr=$this->lom_alternate_model->getlomsub($list->reqid);
              foreach($subtrArr as $subtrlist)
            {
               $nav_tools['tr'].="<td>".$subtrlist->exitsingpart."</td>
                    <td>".$subtrlist->exitsingmake."</td>";

            }
            $meuser = $this->lom_alternate_model->getSingleValue('lom_alternate',' and reqid="'.$list->reqid.'"','me_user');            
           
            foreach($historyArr as $historyArr_list){
                $comments=$historyArr_list->comments;
                $attachment=$historyArr_list->attachment;
                $date_t=$historyArr_list->timestamp;
            }

            $nav_tools['tr'].=  "
                                    <td >".$unitno."<input type='hidden' id='reqid".$j."' name='reqid[]' value='".$list->reqid."'/><input type='hidden' id='uniqreqid".$j."' name='uniqreqid".$j."' value='".$list->reqid."'/></td>  
                                    <td >".$this->employeedetails->getName($meuser)."<input type='hidden' name='me_user".$j."' value='".$this->employeedetails->getName($meuser)."'></td>
                                    <td >".$comments."</td> 
                                    <td >".$date_t."</td>        
                                    <td ><textarea name='designer_comments".$j."' id='designer_comments".$j."'></textarea></td>
                                    <td ><a href='".base_url()."index.php/inbox/lom_alternate/attachmentdwn/".$attachment."'>download</a></td>
                                    
                                </tr style='width:10%;'>";
            
            $j++;
        } 


        if($empcode !=''){
            $this->load->view('inbox/lom_alternate_designer_confirmtn',$nav_tools);//both alternate and alternate part view same
        }else{
            $this->load->view('error');
        }

        $this->load->view('footer');

    }
     function designer_confirmation_save(){
          $reqid=$this->input->post('reqid');
          // print_r($reqid);
            for($i=0;$i<count($reqid);$i++){
           $designer_comments = $this->input->post('designer_comments'.($i+1));
           $me_user=$this->input->post('me_user'.($i+1));
           $uniqreqid=$this->input->post('uniqreqid'.($i+1)); 
           if(!empty($designer_comments)){
             $arrlisr=$this->lom_alternate_model->getrequest($uniqreqid);  
              
                foreach($arrlisr as $arrproperties)
        
                $post_array=array('status'=>'0'); //print_r($post_array);
                $getFields_qry=$this->lom_alternate_model->updatebyme($post_array,$arrproperties->unit_no,$uniqreqid);  
                $update_arry =array('live'=>'1',
                                    'comments'=>$designer_comments,
                                    'date'=>date('Y-m-d h:i:s'));  
                 $update_arry = $this->security->xss_clean($update_arry);
                 $this->lom_alternate_model->updateData('lom_alternate_history',$update_arry,array('assocaite'=>$this->session->userdata("user_id"),'status'=>'designer_disp','reqid'=>$uniqreqid)); 
                //  echo $this->db->last_query();exit;
           }
         
           }
           redirect('inbox/lom_alternate/designer_teamconfirmation');
    }


}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */