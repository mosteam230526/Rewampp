<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Lom extends CI_Controller {
/**
 * ark Admin Panel for Codeigniter
 * Author: Abhishek R. Kaushik
 * downloaded from http://devzone.co.in
 *
 */
    public function __construct() {
//        exit;
        parent::__construct();
          $this->load->model('employeedetails',"",true);
          $this->load->model('inbox/leavedetails',"",true);
          $this->load->model('inbox/nns_details',"",true);
          $this->load->model('inbox/maintainace_model',"",true);
          $this->load->model('inbox/workshop_model',"",true);
          $this->load->model('inbox/lommodel',"",true);
          $this->load->library('utilities');
          $this->load->library('form_validation');
          $this->load->library('navigationmenu');
          $this->load->model('inbox/header_model');
//         if (!$this->session->userdata('is_admin_login')) {
//            redirect('admin/home');
//        }
    }

    public function index() {

        $data['title']="Lom";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();
        $titleData['title']="LOM";
      $arr['page'] = 'LOM';
      $user_id=$this->session->userdata("user_id");
   
      $qry="select * from `lom_ntry` where (`hodapproved`='0' and `hod`='".$user_id."') or 
          (`glapproved`='0' and `gl`='".$user_id."')order by `slno` ASC";
      $maindata = $this->db->query($qry)->result();

     $arr['records']=@count($maindata);



$i=1;
$approve_status='';
$main_data='';
//print_r($maindata);
        foreach($maindata as $list)
        {
            

              $disbled='';
          $approve_status='<input type="radio" value="1" title="Approve" onClick="getReasonBox('.$i.',1)" name="approve'.$i.'" '.$disbled.'>
                    <input type="radio" value="R" title="Reject" onClick="getReasonBox('.$i.',2)" name="approve'.$i.'" '.$disbled.'>
                    <textarea id="remarks'.$i.'" name="remarks'.$i.'" ></textarea>
                        ';
$app_display="show";
            $getpartList=$this->lommodel->get_lom_part($list->slno);
            $make_data='';$reason="";
            foreach($getpartList AS $getnoList)
            // print_r($getpartList);
            if($list->reason==1){
                $reason="Single soruce only";            
            }elseif($list->reason==2){
                $reason="Provided at the time of BOM preparation";                
            }elseif($list->reason==3){
                $reason="Testing Purpose";            
            }elseif($list->reason==4){
                $reason="Manufacturer pre production";                
            }elseif($list->reason==5){
                $reason="Functional Alternate is Avaliable : \n".$list->mat_code."\n".$this->utilities->getShortText($list->mat_code);   
                
            }
            //if($list->single_source==1){$single_source="RDSO Approved Part";}elseif($list->single_source==2){$single_source="Other Alternates Are Not Suitable Technically";}elseif($list->single_source==3){$single_source="Specifications Are Available As Per Required Standards";}elseif($list->single_source==4){$single_source=$list->others;}else{ $single_source="";}
            $special_ref="";
            if($list->single_source==1){ 
                $single_source="Customer Approved Source \n Product Code: ".$list->product_code."\n Ed-no :".$list->ed_no."\n Page/Serial no : ".$list->page_r_serial;   
                $special_ref="<a href='".base_url()."index.php/lom/downloadSpecialRef/".$list->special_ref."'>".$list->special_ref."</a>";
            }elseif($list->single_source==2){
                if($list->detail_source==1){
                    $single_source="Tried for Alternate";
                    $app_display="none";
                    $make_data='<br>
                        <blink><span onclick="getMakeTable('.$list->slno.')" style="color:blue">Verified Makes</span></blink>
                        <table cellspacing="0" cellpadding="2" border="1" style="font-size:12px;display:none; " id="makeTable'.$list->slno.'">
<tbody>
<tr>
<th>SL No</th>
<th>Make</th>
<th>Remarks</th>';
                    $getmakedata=$this->lommodel->getmakedata($list->slno);
                    $m=1;
                    foreach($getmakedata as $mdata)
                    {
                        $make_data.='<tr><td>'.$m.'</td><td>'.$mdata->lom_makes.'</td>
                            <td>'.$mdata->make_rsn.'</td></tr>';
                        $m=$m+1;
                    }
                    $make_data.='</table>';
                }else if($list->detail_source==2){
                    $single_source="Not tried for alternate.\nReason:".$list->not_tried_rsn."\nExpected Date to Provide Alternate Source:".$list->not_date;
                }
               // $single_source="Other alternate parts are not suitable"."\n".$list->detail_source;
                
            }elseif($list->single_source==3){$single_source=$list->others;}else{ $single_source="";}
            
            $prod_code=$this->lommodel->getProductCode($list->prod_alloc);
            if(!empty($prod_code)){ $prod_code=$prod_code;}else{$prod_code='No Product Code';}
            $description=$list->description;
            if(!empty($description)){ $description=$description;}else{$description='No Description';}
            $pack_just="";
            if($list->pack_just!=''){
                $pack_just="<span style='font-style:10px;color:red;'><b>Justification of Package : </b>".$list->pack_just."</span><br>";
            }
            //echo $list->gl;
            $main_data.="<tr>
                <td><input type='hidden' name='head_rou".$i."' id='head_rou".$i."' value='".$list->glapproved."'>
                    <input type='hidden' id='isreject".$i."' name='isreject".$i."' value='0' />
                    <input type='hidden' id='slno".$i."' name='slno".$i."' value='".$list->slno."' />$list->slno<br>
                        <a href='".base_url()."index.php/lom/lom_hod_view/".$list->slno."' class='fancybox fancybox.ajax'>View</a>
                        </td>
                    <input type='hidden' name='records' value='".$arr['records']."' style='width:20px' readonly >
                    <!--<input type='hidden'>-->
                    <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".$prod_code."</td>
                <td>".$description."</td>
                <td>".@$getnoList->partno."</td>
                <td>".@$getnoList->make."</td>
                <td><textarea class='fontcolor_div' readonly onfocus='textareaAdjust(this)'>".@$reason.':'.@$single_source."
                    </textarea>".@$make_data.@$special_ref."<br>".$pack_just."</td>
                <td style='display:".$app_display."' id='td_".$list->slno."'>".$approve_status."</td>
                </tr>";
            $i++;
        }
        $arr['main_list']=$main_data;
        $this->load->view('header',$data);
        $this->load->view('title',$titleData);
        $this->load->view('inbox/lom_view',$arr);
        $this->load->view('footer');
    }

     function setApprove()
    {
        $records=$this->input->post('records');
        $user_id=$this->session->userdata("user_id");
        
        $approve_status='';
        for($i=1;$i<=$records;$i++)
        {
            if($this->input->post('approve'.$i)!=''){
        $approve_status=$this->input->post('approve'.$i);
        $remarks=$this->input->post('remarks'.$i);
        $ack=$this->input->post('slno'.$i);
            // print_r($array);return;
            $bodymsg="";
            $list=$this->lommodel->getNtryDetails($ack);
            
        if($this->input->post('head_rou'.$i)=='7'||$this->input->post('head_rou'.$i)=='1'){
            $status='';
            if($approve_status=='R'){
                $status=2;
            }else{
                $status=0;
            }
            $array=array('hodapproved'=>$approve_status,'status'=>$status,'approve_date'=>date('Y-m-d H:i:s'));
            $hod=$list['hod'];
            $bodymsg="Your New Material Code Request is Approved and released to Material Master team. ";
        }else{
            $hodapproved='';
            if($approve_status=='R'){
                $hodapproved=2;
            }else{
                $hodapproved=0;
            }
            $array=array('glapproved'=>$approve_status,'hodapproved'=>$hodapproved,'gl_date'=>date('Y-m-d H:i:s'));
            $hod=$list['gl'];
            $bodymsg="Your New material code request is Approved and forwarded to Design HEAD approval. ";
        }
           
            //print_r($list);
            $createdby=$list['createdby'];
            $this->lommodel->setApprove($array,$ack);
            if($approve_status=='1'){
                $data_his=array('slno'=>$ack,
                            'status'=>6,
                            'comments'=>$remarks,
                            'date'=>date('Y-m-d'),
                            'assocaite'=>$hod);
            $this->lommodel->insertintohis($data_his);
            $from=$this->employeedetails->getMailId($hod);
            $to=$this->employeedetails->getMailId($createdby);
            $cc=$this->getLomTeam();
            //$from="srikanth_p@medhaindia.com";   
            //$to="srikanth_p@medhaindia.com";
            $subject="Material Master Code Request for Single Source item is Aprroved - ".$ack;
            $bcc='srikanth_p@medhaindia.com';
            $cc="";//$cc="karunajyothip@medhaindia.com";
            $body='Dear Associate,<br><br>';
            $body.=$bodymsg.$remarks;
            $body.='<br><br>Regards,<br>';
            $body.='<em>'.$this->employeedetails->getName($hod).'</em>';
            $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
            //print_r($mailArray);
            $this->utilities->sendingmail($mailArray);		
            unset($to,$cc,$bcc,$subject,$body);
            }
            if($approve_status=='R'){
                $from=$this->employeedetails->getMailId($hod);
                $to=$this->employeedetails->getMailId($createdby);
                //$from="srikanth_p@medhaindia.com";   
                //$to="srikanth_p@medhaindia.com";
                $subject="Material Master Code Request for Single Source item is Rejected - ".$ack;
                $bcc='srikanth_p@medhaindia.com';
                $cc="";//$cc="karunajyothip@medhaindia.com";
                $body='Dear Associate,<br><br>';
                $body.="Your New Material Code Request is Rejected -".$remarks;
                $body.='<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($hod).'</em>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                //print_r($mailArray);
                $this->utilities->sendingmail($mailArray);		
                unset($to,$cc,$bcc,$subject,$body);
            }
}
           
     }
 redirect('inbox/lom/index');

    }

 function get_category($cat_id)
    {

         $cat_name=$this->utilities->getConditionData(array('table'=>'maintenance_cotegory_master',
                'field'=>'cat_name','required_field'=>'cat_name'
   ,'condition'=>' and `cat_no`="'.$cat_id.'" '));
	return $cat_name;
    }
       function getPurpose_name($array=array())
{


    $purname=$this->utilities->getConditionData(array('table'=>'workshop_purpose_master_lpo',
                'field'=>'purpose_name','required_field'=>'purpose_name'
   ,'condition'=>' and `purpose_id`="'.$array['purpose_id'].'" '));
	return $purname;
}
function getLomTeam()
    {
        $lom_team_qry=$this->lommodel->getLomTeam();        
        foreach($lom_team_qry as $lom_team_tow)
        {
            $team_arr[]=$this->employeedetails->getMailId($lom_team_tow->empcode);
        }
        $team_mail=  implode(@$team_arr, ',');
        return $team_mail;
    }

    function hodAppvlistlom(){
        $data['title']="HOD APPROVE";
        $data['empcode']=$this->session->userdata("user_id");
        $data['employeedetails']=$this->employeedetails->getEmployeeName($this->session->userdata("user_id"));
        $data['empDept']=  $this->employeedetails->getDept($this->session->userdata("user_id"));
        $data['navigationmenu']=$this->navigationmenu->navigationTabs();        
        $this->load->view('header',$data);
        
        
        $titleData['title']="Approval List";
        $this->load->view('title',$titleData);   
        $emp = $this->session->userdata("user_id");
        $getAdminList=$this->lommodel->gethodlist($emp); 
        
        $nav_tools['tr']="";$i=1;
      
        foreach($getAdminList as $list)
        {      
            $getpartList=$this->lommodel->get_lom_part($list->slno); 
            foreach($getpartList AS $getnoList)
                
            if($list->reason==1){$reason="Single soruce only";}elseif($list->reason==2){$reason="Provided at the time of BOM preparation";}elseif($list->reason==3){$reason="Testing Purpose";}elseif($list->reason==4){$reason="Manufacturer pre production";}        
            if($list->single_source==1){ $single_source="Customer Approved Source";}elseif($list->single_source==2){$single_source="Other alternate parts are not suitable";}elseif($list->single_source==3){$single_source=$list->others;}else{ $single_source="";}
            $prod_code=$this->lommodel->getProductCode($list->prod_alloc);
            if(!empty($prod_code)){ $prod_code=$prod_code;}else{$prod_code='No Product Code';}
            $description=$list->description;
            if(!empty($description)){ $description=$description;}else{$description='No Description';}
            $pack_just="";
            if($list->pack_just!=''){
                $pack_just="<span style='font-style:10px;color:pink;'><b>Justification of Package : </b>".$list->pack_just."</span><br>";
            }
            $part_cat="";
            if($list->part_cat=="fast"){
                $part_cat="Standard Part-Fast Moving";
            }else if($list->part_cat=="slow"){
                $part_cat="Standard Part-Slow Moving";
            }else if($list->part_cat=="cust"){
                $part_cat="Customised";
            }
            $nav_tools['tr'].="<tr>
                <td><input type='hidden' id='isreject".$i."' name='isreject".$i."' value='0' />
                    <input type='hidden' id='slno' name='slno[]' value='".$list->slno."' />$list->slno<br /><a href='".base_url()."index.php/lom/lom_hod_view/".$list->slno."'>View</a></td>        
                <td>".$this->employeedetails->getName($list->createdby)."</td>
                <td>".$prod_code."</td>
                <td>".$description."</td>        
                <td>".$getnoList->partno."</td>
                <td>".$getnoList->make."</td>
                <td>".@$reason.'<br /><span style=" background-color:#DCDCDC; ">'.$single_source.'</span>'."</td>        
                <td>".$part_cat."</td>
                <td>".$pack_just."
                <input type='radio' id='approve".$i."' name='approve".$i."' onchange='oncheck1(this.parentNode.parentNode.rowIndex)' /><label>Approved</label><br />
                    <input type='radio' id='reject".$i."'  name='approve".$i."' onchange='oncheck2(this.parentNode.parentNode.rowIndex)'/><label>Reject</label>
                   <span style='display: none' id='spanshow".$i."' name='spanshow' ><textarea id='remarks".$i."' name='remarks[]' ></textarea></span></td>
                       
                </tr>";
            
            $i++;
        }
        if($this->session->userdata("user_id")!=''){
            $this->load->view('lomhodlist',$nav_tools);
        }else{
            $this->load->view('error');
        } 
        $this->load->view('footer');
    }

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */