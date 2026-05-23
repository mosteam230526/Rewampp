<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of kaizendetails
 *
 * @author ps502001
 */
class Header_model extends CI_Model {
    //put your code here
    function  __construct()
    {
        
    }



    function getLeavecount()
    {
        $user_id=$this->session->userdata("user_id");
        $role=$this->employeedetails->getAssRole($user_id);
        $array['approved_by']=$user_id;
        $condi=" and approved_by='
    ".$array['approved_by']."'";
        $order=" order by `ack` ASC";
        $qry ="Select * from user_leave_apply_ack where  `empcode`<>'0' and (`approve_status`='0' or `approve_status`='5')".$condi.$order; // select data from db

        //$qry ="Select * from user_leave_apply_ack `empcode`=904456 and `approved_by`=901109 ";

        $arr['user_leave'] = $this->db->query($qry)->result_array();
        $leaverecords=@count($arr['user_leave']);
        return $leaverecords;
    }

function getPOcount()
    {
        $fairecords=0;
        $hod=$this->session->userdata("user_id");
         $cond_ss=" and `gassociate`='".$this->session->userdata("user_id")."'";
        $qry=$this->db->query("select `plant` from `po_group_master` where `delete1`='0' ".$cond_ss);
        $plantarry="";
        foreach($qry->result() as $row){
            $plantarry[]=$row->plant;
        }
        $plant = implode(',',$plantarry);
        $qry="select * from `po_sap_data` where `delete1`='0' and `ir_status`='0' and `pogroup` IN (select gtype from `po_group_master` where `gassociate`='".$this->session->userdata("user_id")."')
                 ";
//        if($this->session->userdata("user_id")==907502)
//        {
//            echo $plant;
//        }
        if($plant!=''){
            $qry="select * from `po_sap_data` where `delete1`='0' and `ir_status`='0' and `pogroup` IN (select gtype from `po_group_master` where `gassociate`='".$this->session->userdata("user_id")."')
                 and `plant` IN (".$plant.")";
        
        }
         $arr['po_data'] = $this->db->query($qry)->result_array();
        $fairecords=@count($arr['po_data']);
        return $fairecords;
        


        // $cond_ss=" and `gassociate`='".$this->session->userdata("user_id")."'";
        // $qry=$this->db->query("select `plant` from `po_group_master` where `delete1`='0' ".$cond_ss);
        // $plant="";
        // foreach($qry->result() as $row){
        //     $plant=$row->plant;
        // }
        // $qry="select * from `po_sap_data` where `delete1`='0' and `ir_status`='0' and `pogroup` IN (select gtype from `po_group_master` where `gassociate`='".$this->session->userdata("user_id")."')
        //          ";
        
        // if($plant!=''){
        //     $qry="select * from `po_sap_data` where `delete1`='0' and `ir_status`='0' and `pogroup` IN (select gtype from `po_group_master` where `gassociate`='".$this->session->userdata("user_id")."')
        //          and `plant` IN (".$plant.")";
        
        // }
        
        // $arr['po_data'] = $this->db->query($qry)->result_array();
        // $fairecords=@count($arr['po_data']);
        // return $fairecords;
    }
    
    function getPOApprovalcount()
    {
        $fairecords=0;
        $hod=$this->session->userdata("user_id");
    $qry="select * from `po_sap_data` where `delete1`='0' and `approvalsts`='0' and `ir_status`=2 and `approvalat`='".$this->session->userdata("user_id")."'and `ir_status`<>'0'";
    $arr['po_data'] = $this->db->query($qry)->result_array();
         $fairecords=@count($arr['po_data']);
         return $fairecords;
    }
    
    function getOTonOD()
    {
        $qry=$this->db->query("select count(*) as cnt from `leave_ot_on_od` where `delete1`='0' and `hod_aprl_sts`='0' and `hod`='".$this->session->userdata("user_id")."' ");
        foreach($qry->result() as $row){
            return $row->cnt;
        }
    }
    
    function getEDProdcount()
    {
        $qry=$this->db->query("select count(*) as cnt from `metracker_ntry` where `delete1`='0' and `hod_sts`='0' and `hod`='".$this->session->userdata("user_id")."' ");
        foreach($qry->result() as $row){
            return $row->cnt;
        }
    }
    
    function getHODAssigncount()
    {
        $qry=$this->db->query("select count(*) as cnt from `metracker_ntry` where `delete1`='0' and (`hod_sts`='9' or `hod_sts`='1') and `me_track_sts`=0 ");
        foreach($qry->result() as $row){
            return $row->cnt;
        }
    }
    
    function geusercntList()
    {
        $qry=$this->db->query("select count(*) as cnt from `metracker_ntry` where `delete1`='0' and `empcode`='".$this->session->userdata("user_id")."' and `me_track_sts`=3");
        foreach($qry->result() as $row){
            return $row->cnt;
        }
    }    
    
    function pcnPeerVer()
    {
        //echo "select count(*) as cnt from `lom_newrequest` where `delete1`='0' and `peer_team`='".$this->session->userdata("user_id")."' and `status`=8";
        $qry=$this->db->query("select count(*) as cnt from `lom_newrequest` where `delete1`='0' and `peer_team`='".$this->session->userdata("user_id")."' and `status`=8");
        foreach($qry->result() as $row){
            return $row->cnt;
        }
    }
            
    function altNotDate()
    {
        $qry=$this->db->query("select count(*) as cnt from `lom_ntry` where `completed`='1' and (`not_date`<>'0000-00-00' and `not_date`<>'') and `not_date_sts`=0 
                and `createdby`='".$this->session->userdata("user_id")."' and `alt_sts`<>'0'");
        foreach($qry->result() as $row){
            return $row->cnt;
        }
    }
    
    function geAssignedList()
    {
        //echo "select count(*) as cnt from `metracker_ntry` where `delete1`='0' and `me_user`='".$this->session->userdata("user_id")."' and `me_track_sts`<>8 and `me_track_sts`<>3 and `me_track_sts`<>0";
        $qry=$this->db->query("select count(*) as cnt from `metracker_ntry` where `delete1`='0' and `me_user`='".$this->session->userdata("user_id")."' and `me_track_sts`<>8 and `me_track_sts`<>3 and `me_track_sts`<>7 and `me_track_sts`<>0");
        foreach($qry->result() as $row){
            return $row->cnt;
        }
    }

    function getNnscount()
    {
        $nnsrecords=0;
        $user_id=$this->session->userdata("user_id");
        $role=$this->employeedetails->getAssRole($user_id);
        if($role!='TM'&& $role!='TL' && $role!='GL'){
            $array['approved_by']=$user_id;
            $condi=" and hod_code='".$array['approved_by']."'";
            $order=" order by `slno` ASC";

            $qry ="Select * from nns_usr_ntry where  `slno`<>'0' and  `hod_dcsn`='0' and `sts_up`!='6' ".$condi." or (`sts`='7'  and `edbd_code`=".$user_id." )".$order;// select data from db

            //$qry ="Select * from user_leave_apply_ack `empcode`=904456 and `approved_by`=901109 ";

            @$arr['nns_data'] = $this->db->query($qry)->result_array();
            $nnsrecords=@count($arr['nns_data']);
        }if($role=='MD'){
            $qry ="SELECT * FROM `nns_usr_ntry` WHERE  `sts`='7' and  `pb_sub_type`<>'153' and `hod_code`<>'0' and `delete1`='0' and  `edbd_code`=".$user_id." "; // select data from db
            //$qry ="Select * from user_leave_apply_ack `empcode`=904456 and `approved_by`=901109 ";
            $arr['nns_data'] = $this->db->query($qry)->result_array();
            $nnsrecords=@count($arr['nns_data']);
        }
        return $nnsrecords;
    }
    
    function getGL_FAIcount()
    {
        $fairecords=0;
        $hod=$this->session->userdata("user_id");
        $qry="select * from `fai_details` where `gl_sts`='0' and `gl`='".$hod."'";
        $arr['fai_data'] = $this->db->query($qry)->result_array();
        $fairecords=@count($arr['fai_data']);
        return $fairecords;
    }
    
    function getFAIcount()
    {
        $fairecords=0;
        $hod=$this->session->userdata("user_id");
        $qry="select * from `fai_details` where `hod_sts`='0' and `hod`='".$hod."'";
        $arr['fai_data'] = $this->db->query($qry)->result_array();
        $fairecords=@count($arr['fai_data']);
        return $fairecords;
    }

    function getKaizencount()
    {
        $user_id=$this->session->userdata("user_id");
        $deptcode=$this->employeedetails->getDeptCode($user_id);
        if($user_id==903916){
            $dept="";
            //$dept=" and ksn.`hod`='900029'";
        }else{
            $dept=" and ksn.`hod`='".$user_id."'";
        }
        $order=" order by um.`empname`";
        $fqry=" and ksn.`hod_aprl_sts`='0' ".$dept;
        //echo "select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' ".$fqry.$order;
        $query=$this->db->query("select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' ".$fqry.$order);
        $arr['kaizen_hod_data'] = $query->result_array();
        $kaizen_hod=@count($arr['kaizen_hod_data']);

        if($user_id==903916 || $user_id==902246 || $user_id==902555){
            $fqry=" and ksn.`gl_sts`='0' ";
            //$fqry=" and ksn.`gl` LIKE '%900029%' and ksn.`gl_sts`='0'";
        }else{
            $fqry=" and ksn.`gl` LIKE '%".$user_id."%' and ksn.`gl_sts`='0'";
        }
        $order=" order by um.`empname`";
        //ECHO "select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' ".$fqry.$order;
        $qvalue="select ksn.* from `kss_ntry` ksn,`user_master` um where um.`empcode`=ksn.`empcode` and ksn.`slno`<>'0' ".$fqry.$order;
        $arr['kaizen_gl'] = $this->db->query($qvalue)->result_array();
        $kaizengl=@count($arr['kaizen_gl']);
        $kaizencount=$kaizengl+$kaizen_hod;
        return $kaizencount;
    }

    function getmaintanncecount()
    {
        $user_id=$this->session->userdata("user_id");
        $qvalue ="SELECT * FROM `maintenance_ntry` where `hod`='".$user_id."'
                                 and `approval`='1' and `hod_sts`='0' ";
        $arr['main_data'] = $this->db->query($qvalue)->result_array();
        $maincount=@count($arr['main_data']);
        return $maincount;
    }

    function getPahrcount()
    {
        $user_id=$this->session->userdata("user_id");
        $qry ="SELECT `slno`,`ntry_date`, `empcode`, `complaint_main_type`, `complaint_type`,
    `description` FROM `pahr_complaint_details` WHERE `hod`='".$user_id."'  and `hod_aprl_sts`='0'" ;
        $maindata = $this->db->query($qry)->result_array();
        $pahrcount=@count($maindata);
        return $pahrcount;
    }

    function getLomCount()
    {
        $user_id=$this->session->userdata("user_id");
        $qry="select * from `lom_ntry` where (`hodapproved`='0' and `hod`='".$user_id."')
              or (`glapproved`='0' and `gl`='".$user_id."')order by `slno` ASC";
        $maindata = $this->db->query($qry)->result();
        $lomcount=@count($maindata);
        return $lomcount;
    }
    
    function qccount()
    {
        $user_id=$this->session->userdata("user_id");
        $qry="select * from `qcc_registration` where  `hodapproved`='0' and hod =$user_id and `delete1`='0' ";
        $maindata = $this->db->query($qry)->result();
        $qccount=@count($maindata);
        return $qccount;
    }
    
    function cipcount()
    {
        $user_id=$this->session->userdata("user_id");
        $qry="select * from `cip_registration` where  `hodapproved`='2' and hod =$user_id ";
        $maindata = $this->db->query($qry)->result();
        $cipcount=@count($maindata);
        return $cipcount;
    }
    
    function getEdpcount()
    {
        $user_id=$this->session->userdata("user_id");
        $qry ="SELECT * FROM `main_tr_nd_usr` WHERE `approve_by`='".$user_id."' and `rqstd_date`>'2017-01-01' and `approve_sts`='0'" ;
        $edpdata = $this->db->query($qry)->result_array();
        $edpcount=@count($edpdata);
        return $edpcount;
    }
 
    function planning_hodapproval_list()
    {
        $user_id=$this->session->userdata("user_id");        
        $hod=$user_id;
        $hod_cond=" and `planning_details`.`hod`='".$hod."'";
        if($hod=="903424" || $hod=="901111"|| $hod=="903916"){
            $hod_cond="";
        }
        $query="select distinct `planning_details`.`uniq_slno`,`planning_details`.`empcode`,`planning_details`.`ntry_date`,`planning_details`.`ntry_time` from `planning_sub_details`,`planning_details` where
            `planning_sub_details`.`hod_aprl_sts`='0' ".$hod_cond."
                and `planning_sub_details`.`uniq_slno`=`planning_details`.`uniq_slno`";
        $planningdata = $this->db->query($query)->result_array();
        return @count($planningdata);;
    }

    function gettrainingcount($user_id)
    {
        $qry="select distinct(nominee) as nominee,event_id,mail_status from `training_nominees_ntry` where `hod`='".$user_id."' and `overall`='0' and `approved_by`='0' and  `date`>'2018-01-01' ";
        $traindata = $this->db->query($qry)->result_array();
        $empdata=array();
        foreach($traindata as $train)
        { 
           $query = $this->db->query("SELECT * FROM training_event_ntry WHERE event_id = '".$train['event_id']."' AND training_eval IN (2,3)");
           if ($query->num_rows() > 0) {
                $event_id = $query->row()->event_id;
                $event_end_date=$this->getConditionData(array('table'=>'training_event_ntry',
                'field'=>'end_date','required_field'=>'end_date'
                ,'condition'=>' and event_id="'.$event_id.'" '));
                $days_diff=$this->getConditionQuery(array('query'=>'select datediff("'.date('Y-m-d').'","'.$event_end_date.'") as days_diff ',
                'field'=>'days_diff'));
                $status=$this->utilities->getConditionData(array('table'=>'training_nominees_attendance',
                                            'field'=>'status','required_field'=>'status'
                                            ,'condition'=>' and `event_id`="'.$train['event_id'].'" and  `nominee`="'.$train['nominee'].'" '));
            $check_db=$this->db->query("select * from `user_master` where `empcode`='".$train['nominee']."'  and `crnt_sts`=1 ");
            $check_num=$check_db->num_rows();
              // if($check_num!="" && $days_diff>=15 && $train['mail_status']=='1' ||$check_num!="0" && $days_diff>=15 && $train['mail_status']=='1'){
            if($check_num!="" && $check_num!="0" &&  $days_diff>=15 && $status=="P"){
                $empdata[]=$train['nominee'];
            }
        }
        $traineecount=@count($empdata);
        return $traineecount;
    }




//         function gettrainingcount($user_id){
//
//        $qry="select distinct(nominee) as nominee,event_id,date from `training_nominees_ntry` where `hod`='".$user_id."' and `approved_by`='0' ";
//        $traindata = $this->db->query($qry)->result_array();
//        $empdata=array();
//        foreach($traindata as $train){
//
//            $reportsEventDates=$this->getEventStartEndDates(array('event_id'=>$train['event_id']));
//        foreach($reportsEventDates as $dates);
//        $start=$dates->start_date;
//        $end=$dates->end_date;
//            $days_diff=$this->getConditionQuery(array('query'=>'select datediff("'.date('Y-m-d').'","'.$start.'") as days_diff ',
//                'field'=>'days_diff'));
//	if($days_diff>15){
//              $check_db=$this->db->query("select * from `user_master` where `empcode`='".$train['nominee']."'  and `crnt_sts`=1 ");
//              $check_num=$check_db->num_rows();
//              if($check_num!=""||$check_num!="0"){
//              $empdata[]=$train['nominee'];
//           // print_r($train);
//                       }
//        }
//
//       }
//       $traineecount=@count($empdata);
//     return $traineecount;
//    }




    function getWorkshopcount(){
           $user_id=$this->session->userdata("user_id");
      $qry="SELECT * FROM `workshop_lpo_ntry` where `delete1`='0' and `hod_status`='0' and `hod_code`= '".$user_id."' ";
      $maindata = $this->db->query($qry)->result_array();
     return @count($maindata);
    }
          function getalldataCount()
    {
      $user_id=$this->session->userdata("user_id");
      $dept=$this->employeedetails->getDeptCode($user_id);
      $role=$this->employeedetails->getAssRole($user_id);
      if($role!="TM"&& $role!="TL" && $role!="GL" && $role!=""){
      //$dept=1304;
       $qry="select * from `ecr_usr_ntry` where  `hod_sts`='0' and `deptcode` =$dept ";
       $ecmdata = $this->db->query($qry)->result_array();
     return @count($ecmdata);
      }else{
          @$ecmdata=0;
          return @$ecmdata;
      }
    }

        function getApprovalOD_PermissionList()
    {

         $user_id=$this->session->userdata("user_id");
	$condi=" and approved_by='".$user_id."'";
	//$this->db->order_by("ack","ASC");
	$order=" order by `ack` ASC";
//       $query=$this->db->get_where('user_leave_apply_ack',$condi);
        $qry="select ack,empcode,start_date,end_date,start_time,end_time,day_type,type,hours,tr_type,visit_place,
            approve_status,purpose from user_leave_od_permission_ntry
            where `empcode`<>'0' and (`approve_status`='0')".$condi.$order;
	$oddata = $this->db->query($qry)->result_array();
     return @count($oddata);
    }
      function getrmlist()
    {
            $user_id=$this->session->userdata("user_id");
//        echo "SELECT * FROM `pointkss_ntry` where
//		  `rm_sts`='0' or (`rm_sts`='1' and `rm_impl_sts`<>'COMP' and `rm_impl_resp`='RM') and `rm`='".$array['rm']."'";
//        $query= $this->db->query("SELECT * FROM `pointkss_ntry` where
//		  (`rm_sts`='0' or `rm_sts`='1' and `rm_impl_sts`<>'COMP' and `rm_impl_resp`='RM') and `rm`='".$array['rm']."'");
        if($user_id=="903916"){
$qry="SELECT * FROM `pointkss_ntry` where (`rm_sts`='0' or `under_rm`='2' or `under_rm`='0' or `under_rm`='4')";
        }else{
$qry="SELECT * FROM `pointkss_ntry` where (`rm_sts`='0' or `under_rm`='2' or `under_rm`='0' or `under_rm`='4') and `rm`='".$user_id."'";
        }
        $rmdata = $this->db->query($qry)->result_array();
     return @count($rmdata);
    }
    function gethodlist($array=array())
    {
        $user_id=$this->session->userdata("user_id");
        $role=$this->employeedetails->getAssRole($user_id);
        if($role=="HOD"||$role=="HEAD"||$role=="MD"||$role=="DR"){
            if($this->session->userdata("user_id")=="903916" ){
            $query="SELECT * FROM `pointkss_ntry` where (`under_hod`='4' or `under_hod`='2')";
            }else{
            $query="SELECT * FROM `pointkss_ntry` where (`under_hod`='4' or `under_hod`='2') and `hod`='".$user_id."'";
            }
             $data = $this->db->query($query)->result_array();  
        }else{
            $user_id=$this->session->userdata("user_id");
            if($user_id=="903916"){
                $qry="SELECT * FROM `pointkss_ntry` where (`rm_sts`='0' or `under_rm`='2' or `under_rm`='0' or `under_rm`='4')";
            }else{
                $qry="SELECT * FROM `pointkss_ntry` where (`rm_sts`='0' or `under_rm`='2' or `under_rm`='0' or `under_rm`='4') and `rm`='".$user_id."'";
            }
            $data = $this->db->query($qry)->result_array();
        }

     return @count($data);
    }

    function getDrawingCount(){
              /** Drwaing  **/
        
        $this->load->model('drawing_master');
        $user_id=$this->session->userdata("user_id");
        $ass_role=$this->employeedetails->getAssRole($user_id);
       if(($ass_role=="GL" || $ass_role=="TM" || $ass_role=="TL") && $this->session->userdata("user_id") !='901170' && $this->session->userdata("user_id") !='900014' && $this->session->userdata("user_id") !='902553' && $this->session->userdata("user_id") !='900472' 
          && $this->session->userdata("user_id") !='900507' && $this->session->userdata("user_id") !='900502' && $this->session->userdata("user_id") !='900486' && $this->session->userdata("user_id") !='900312')
        {
          $createrstatus="createrstatus"; //cond passing in quert db
           $checkerstatus="checkerstatus"; //cond passing in quert db

           //getting emp's under GL

           $listofemployes= $this->drawing_master->getemps($this->session->userdata("user_id"));
           $varemps=array();
           foreach($listofemployes as $emps){ array_push($varemps,$emps->empcode); }
           $mgr=join(',',$varemps);
           $getAdminList=$this->drawing_master->getalldata($mgr,$createrstatus,$checkerstatus);
           $drawingCount=count($getAdminList);
        }
 /*if(($ass_role=="HOD") || ($this->session->userdata("user_id")=='901170' || $this->session->userdata("user_id") =='900014' || $this->session->userdata("user_id") =='902553' 
            || $this->session->userdata("user_id") =='900472' || $this->session->userdata("user_id") =='900507' || $this->session->userdata("user_id") =='900502'
            || $this->session->userdata("user_id") =='900486' || $this->session->userdata("user_id") =='900312'))*/
           if($ass_role=="HOD"){
               $createrstatus="checkerstatus";  //cond passing in quert db
           $checkerstatus="approverstatus"; //cond passing in quert db

           //getting emp's under HOD
           $listofemployes= $this->drawing_master->getemps($this->session->userdata("user_id"));
           $varemps=array();
           foreach($listofemployes as $emps){ array_push($varemps,$emps->empcode); }
           $mgr=join(',',$varemps);


           $getAdminList=$this->drawing_master->getalldata($mgr,$createrstatus,$checkerstatus);
           $drawingCount=count($getAdminList);
           }
   if($ass_role=="HEAD" || $ass_role=="MD" || $ass_role=="DR" || $ass_role=="CHAI"){
         $createrstatus="checkerstatus";  //cond passing in quert db
           $checkerstatus="approverstatus"; //cond passing in quert db

           //getting emp's under HEAD
           $listofemployes= $this->drawing_master->getemps($this->session->userdata("user_id"));
           $varemps=array();
           foreach($listofemployes as $emps){  array_push($varemps,$emps->empcode); }
           $mgr=join(',',$varemps);


           $getAdminList=$this->drawing_master->getalldata($mgr,$createrstatus,$checkerstatus);
           $drawingCount=count($getAdminList);
   }

return @$drawingCount;
        /** Drwaing  **/
    }
    function getDrawingCount1(){
              /** Drwaing  **/
        $this->load->model('drawing_master');
        $user_id=$this->session->userdata("user_id");
        $ass_role=$this->employeedetails->getAssRole($user_id);
    if(($ass_role=="TM") || ($ass_role=="TL") || ($ass_role=="GL"))
           {
           $createrstatus="checkerstatus";  //cond passing in quert db
           $checkerstatus="approverstatus"; //cond passing in quert db

           //getting emp's under HOD
           $listofemployes= $this->drawing_master->getemps($this->session->userdata("user_id"));
           $varemps=array();
           foreach($listofemployes as $emps){ array_push($varemps,$emps->empcode); }
           $mgr=join(',',$varemps);


           $getAdminList=$this->drawing_master->getalldata1($mgr,$createrstatus,$checkerstatus);
           $drawingCount1=count($getAdminList);
           

           return @$drawingCount1;
           }
        /** Drwaing  **/
    }
function ncCount(){

         $this->load->model('drawing_master');
        $user_id=$this->session->userdata("user_id");
        $ass_role=$this->employeedetails->getAssRole($user_id);
        if($ass_role=="HOD"){
          $qry="SELECT * FROM `nc_generation` WHERE `status`='8' and `hod_status`<>'1' and `hod_code`='".$user_id."' ";
           $data = $this->db->query($qry)->result_array();
        }
        if($ass_role=="DR"){
              $qry="SELECT * FROM `nc_generation` WHERE `status`='8' and `hod_status`='1' and `edp_status`<>'1' and `edp_code`='".$user_id."' ";
               $data = $this->db->query($qry)->result_array();
        }

        return @count($data);
}

	  function getConditionQuery($array=array())
    {
        $query= $this->db->query($array['query']);
        if(@trim($array['field'])==""){
            return  $query=$query->result();
	}elseif(@trim($array['field'])!="" || @trim($array['field'])!="*"){
            $queryv=$query->result();
            foreach($queryv as $data);
            return @$data->$array['field'];
        }elseif($array['debug']==true){
            return $array['query'];
	}
    }
  function getEventStartEndDates($array=array())
    {
        $this->db->select('start_date,end_date');
        $event_id=$array['event_id'];

        $query=$this->db->get_where('training_event_ntry',array('delete1' => 0,
            'event_id'=>$event_id));
        return $query->result();
    }

     	   function getConditionData($array=array())
    {
		if(@$array['del_object']!=''){
			$del_object=$array['del_object'].'.';
			}else{
				$del_object='';
				}

        $queryv="select ".$array['field']." from `".$array['table']."`
            where ".$del_object."`delete1`='0' ".$array['condition']."";
        //echo $queryv;
        $query= $this->db->query($queryv);
        $query=$query->result();
        if(@$array['debug']!=true){
            foreach($query as $data);
            if(@$array['required_field']!=""){
                return @$data->$array['required_field'];
            }else{
                return @$data->$array['field'];}
        }else{
            return $queryv;
        }
    }
    
    function apCount()
    {
        $this->load->model('lom_alternate_model');
        $empcode=$this->session->userdata("user_id");
        // echo "select * from `lom_alternate` where `hodapproved`='0' and ((`hod`='".$empcode."') OR (`hod`='902128' and ".$this->session->userdata("user_id")."='902481' AND `dept`='1319')) and `typeofrequest`='3' order by `reqid` ASC";exit;
        $qry="select * from `lom_alternate` where `hodapproved`='0' and ((`hod`='".$empcode."') OR (`hod`='902128' and ".$this->session->userdata("user_id")."='902481' AND `dept`='1319')) and `typeofrequest`='3' order by `reqid` ASC";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    
    function designerCount()
    {
        $this->load->model('lom_alternate_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `lom_alternate_history` where `status`='DA' and 
            `assocaite`='".$empcode."' and `live`='0' and `date` ='0000-00-00' and `ref_id` !='0' and `delete1`='0' order by `reqid` ASC";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    
    function mmaudesignerCount()
    {
        $this->load->model('lom_alternate_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `lom_alternate_history` where `status`='DA' and 
            `assocaite`='".$empcode."' and `live`='0'  and `date` ='0000-00-00' and `ref_id` ='0' and `delete1`='0' order by `reqid` ASC";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }

    function getAssRole($empcode)
    {
        $empcode=array('empcode'=>$empcode);
        $query=$this->db->get_where('user_master',$empcode);
        $q=$query->result();
	foreach($q as $row)
        return @$row->ass_role;
    }
    
    function igi_design_cnt()
    {
        $this->load->model('igi_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `igi_history` where `comments`='' and `status`='12' and FIND_IN_SET('".$empcode."',`assocaite`) and `delete1`='0' order by `id` ASC";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    
    function igi_testing_cnt()
    {
        $this->load->model('igi_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `igi_history` where `comments`='' and `status`='14' and `assocaite`='".$empcode."' and `delete1`='0' order by `id` ASC";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    
    function igi_verification_cnt()
    {
        $this->load->model('igi_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `igi_history` where `comments`='' and `status`='16' and `assocaite`='".$empcode."' and `delete1`='0' order by `id` ASC";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    
    function getprsdata()
    { 
       $this->load->model('prs_master'); 
       $empcode=$this->session->userdata("user_id"); 
       $role=$this->employeedetails->getAssRole($empcode);
       $prs_status="";$feild="";
       if($empcode !='900014' && $empcode !='901379' && ($role=='HOD' || $role=='GL' || $role=='TM' || $role=='TL')){
          $prs_status='1'; $feild="prs_verify";
          $qry="select * from `prs_main` where `prs_status` = ".$prs_status." and `$feild`='".$empcode."' and `delete1`='0' ";
          $data = $this->db->query($qry)->result_array();
          return @count($data);
       }
       elseif($empcode=='900014' || $empcode=='901379' || $role=='HEAD' || $role=="MD" || $role=="DR" || $role=="CHAIRMAN"){
          $prs_status='2'; $feild="prs_approve";
          $qry="select * from `prs_main` where `prs_status` = ".$prs_status." and `$feild`='".$empcode."' and `delete1`='0'";
          $data = $this->db->query($qry)->result_array();
          return @count($data);
       }        
    }
    
    function getprsdata_cap()
    { 
       $this->load->model('prs_master'); 
       $empcode=$this->session->userdata("user_id"); 
       $role=$this->employeedetails->getAssRole($empcode);
       $prs_status="";$feild="";
       if($empcode=='900014' || $role=='HEAD'){
          $prs_status='1'; $feild="prs_verify";
          $qry="select * from `prs_main` where `prs_status` = ".$prs_status." and `$feild`='".$empcode."' and `delete1`='0'";
          $data = $this->db->query($qry)->result_array();
          return @count($data);
       }        
    }

    function get_count_auditee()
    {
        $this->load->model('inbox/audit_model');

        $user_id=$this->session->userdata("user_id");
        $nccount=array();
        $user_list=$this->audit_model->get_user_master();
        foreach($user_list as $empcode)
        {
            $plan_list=$this->audit_model->getReports($empcode->empcode);
            foreach($plan_list as $list){
                $nc_list=$this->audit_model->getpdfData($list->uniq_slno);
                foreach($nc_list as $ncdta)
                {
                    $nccount[]= $ncdta->nc_no;
                }
             }
        }
        $count1=count($nccount);
//         $nccount=array();
//         $plan_list=$this->audit_model->getReports($user_id);
//         foreach($plan_list as $list){
//         $nc_list=$this->audit_model->getpdfData($list->uniq_slno);
//                           foreach($nc_list as $ncdta){
//                              $nccount[]= $ncdta->nc_no;
//                           }
//         }
//
//         $count2=count($nccount);
        $nc_list=$this->audit_model->getNCPendingData();
        $count3=count($nc_list);
        $user_id=$this->session->userdata("user_id");
        $getAssRole=$this->employeedetails->getAssRole($user_id);
        if($getAssRole!='TM' && $getAssRole!='TL'  ){
           return $count1+$count3;
        }else{
            $count=0;
            return $count;
        }
    }

    function getbomdatav()
    { 
       //$this->load->model('drawing_tot_model'); 
        $empcode=$this->session->userdata("user_id"); 
        $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0'  and `type`='339' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    
    function getbomdatav1()
    { 
       //$this->load->model('drawing_tot_model'); 
        $empcode=$this->session->userdata("user_id"); 
        $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0'  and `type`='339' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    
    function getbomdataa()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='339' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getDCDReclist()
    {   
      
        $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='339' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistatp()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='338' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistwf()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='337' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistsd()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='336' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistwd()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='335' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistsf()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='334' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    
    
    function getDCDReclistimsm()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='391' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistimsp()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='392' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistpad()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='393' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistps()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='394' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistfc()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='395' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistqp()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='396' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistcpa()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='397' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclisted()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='399' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getDCDReclistsop()
    {   $empcode=$this->session->userdata("user_id"); 
        $query="SELECT c.`drawing_bom_id`,c.`bom_history_id`,t.`drawing_bom_fid`,t.`drawing_bom_project`,t.`drawing_bom_main_code`,t.`drawing_bom_items` FROM `drawing_tot_bom_history` c,`drawing_tot_bom_final` t WHERE t.`drawing_bom_main_code` NOT LIKE 'BM-%' and
        c.`drawing_bom_id` = t.`drawing_bom_fid` and c.`bom_version` = t.`drawing_bom_rev` and c.`bom_type` = '3' and c.`bom_associate`='".$empcode."' and t.`drawing_bom_status`='9' and c.`delete1`='0' and t.`delete1`='0' and t.`type`='379' and c.`bom_associate` !='903916'  and c.`bom_associate` !='907405'";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    
    function getcft()
    { 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_cft` where `status` = '0' and 
              `empcode`='".$empcode."' and `delete1`='0' and `timestamp`>='2019-10-12 00:00:01'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getcfthod()
    { 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_mom` where `dwg_task_status` = '241' and `dwg_type`='4' and `delete1`='0' and `project_cft`<>0";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function designerCountnotfound()
    {

        $this->load->model('lom_alternate_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `lom_alternate_history` where `status`='DL' and 
            `assocaite`='".$empcode."' and `live`='0'  and `date` ='0000-00-00' and `ref_id` !='0' and `delete1` ='0' order by `reqid` ASC";
        $data = $this->db->query($qry)->result_array();
        

        return @count($data);
    }

     function marktng_teamcount(){
    
        $this->load->model('lom_alternate_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `lom_alternate_history` where `status`='marktngdisplay' and 
            `assocaite` ='".$empcode."' and `live`='0'";

        $data = $this->db->query($qry)->result_array();

        return @count($data);
    }
    
    function bomrevertlist(){

        //$this->load->model('ecm_db_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `drawing_tot_bom_final` where  (`drawing_bom_status`='5' || `drawing_bom_status`='6' || `drawing_bom_status`='0')and `drawing_bom_created`='".$empcode."' and `delete1`='0' and `drawing_bom_fid`>'1141' and  `drawing_bom_main_code` NOT LIKE 'BM-%' ";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    function getbomdataextend()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '10' and 
              `drawing_bom_created`='".$empcode."' and `delete1`='0' and `type`='339' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getnoofcompleteddaysfuture()
    {
        $empcode=$this->session->userdata("user_id"); 
        $sdate=date('Y-m-d');
        $edate=date('Y-m-d',strtotime("+12days"));
        $qry=$this->db->query("SELECT date FROM `yeasr_master` WHERE `hci` != 1 AND `dt` !=1 AND `dws` !='MOFF' AND `date` BETWEEN '".$sdate."' AND '".$edate."' AND `loc`='MSDC'" );
        $dt=$qry->result_array();
        $tr=date('Y-m-d',strtotime(@$dt[7]['date']));
        
        //echo $sdate."=>".$tr;
        
        $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` ='4'  and `enabledoc`='1' and `dateType`='2' and `delete1`='0' and `drawing_bom_created`='".$empcode."'
                 and (`futureDate` between '".$sdate."' and '".$tr."' OR `futureDate`<'".$sdate."') and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
        
        $data = $this->db->query($qry)->result_array();
       return @count($data);       
    }
    function getbomrevertdatafuture()
    { $empcode=$this->session->userdata("user_id"); 
       //echo "select * from `drawing_tot_bom_final` where `drawing_bom_status` = ".$drawing_bom_status ." and `$feild`='".$empcode."' and `delete1`='0' "; /*and `drawing_bom_fid`>'1141'*/
       $query="select * from `drawing_tot_bom_final` where `drawing_bom_status`='12' and `drawing_bom_created`='".$empcode."' and `delete1`='0' 
                and `drawing_bom_fid`>'1141' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getbominputsdata()
    { $empcode=$this->session->userdata("user_id"); 
       //echo "select * from `drawing_tot_bom_final` where `drawing_bom_status` = ".$drawing_bom_status ." and `$feild`='".$empcode."' and `delete1`='0' "; /*and `drawing_bom_fid`>'1141'*/
       $query="select * from `drawing_tot_bom` where `drawing_bom_status`='5' and `me_empcode_release`='".$empcode."' and `delete1`='0' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }function getbominputsdata1()
    { $empcode=$this->session->userdata("user_id"); 
       //echo "select * from `drawing_tot_bom_final` where `drawing_bom_status` = ".$drawing_bom_status ." and `$feild`='".$empcode."' and `delete1`='0' "; /*and `drawing_bom_fid`>'1141'*/
       $query="select * from `drawing_tot_bom` where `drawing_bom_status`='2' and `mev1`='".$empcode."' and `delete1`='0' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }function getbominputsdata2()
    { $empcode=$this->session->userdata("user_id"); 
       //echo "select * from `drawing_tot_bom_final` where `drawing_bom_status` = ".$drawing_bom_status ." and `$feild`='".$empcode."' and `delete1`='0' "; /*and `drawing_bom_fid`>'1141'*/
       $query="select * from `drawing_tot_bom` where `drawing_bom_status`='3' and `mev2`='".$empcode."' and `delete1`='0' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getalldatainputs()
    { 
       $me_empcode=$this->session->userdata("user_id"); 
       $query="select * from `drawing_tot_bom` where `drawing_bom_status` = '0' and `me_empcode` LIKE '%".$me_empcode."%'  and `delete1`='0'";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getbomrevert()
    { 
       $me_empcode=$this->session->userdata("user_id"); 
       $query="select * from `drawing_tot_bom` where `drawing_bom_status` = '383' and `drawing_bom_creater` = '".$me_empcode."'  and `delete1`='0'";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getbomsubmit()
    { 
       $me_empcode=$this->session->userdata("user_id"); 
       $query="select * from `drawing_tot_bom` where `drawing_bom_status` = '1' and `drawing_bom_creater` = '".$me_empcode."' and `drawing_bom_id`>4175
             and `drawing_bom_percentage` != '7' and `delete1`='0'";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getpeer()
    {
        $empcode=$this->session->userdata("user_id");
        $query="select * from `lom_alternate_history` where `status`='PVC' and 
            `assocaite`='".$empcode."' and `date` ='0000-00-00'  and `delete1`='0' order by `reqid` ASC";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getmmcrpeer()
    {
        $empcode=$this->session->userdata("user_id");
        $query="select * from `lom_history` where `status`='PVC' and 
            `assocaite`='".$empcode."' and `date` ='0000-00-00'  and `delete1`='0' order by `id` ASC";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }

      function get_hod_list(){

       $cond="";
       $user_id=$this->session->userdata("user_id");
      if($user_id=='902216'){
     $qry="SELECT * FROM `vnv_entry` WHERE `delete1`='0'  and  (`track_status`='1' or `track_status`='8') and `type`='VNV'  and `type`<>'NVNV' ".$cond;

     $query= $this->db->query($qry);
          return $query->result();
     }else{

          $projectno=$this->utilities->getConditionData(array('table'=>'projects',
                            'field'=>'project_no','required_field'=>'project_no'
                            ,'condition'=>' and `project_ic`="'.$user_id.'" and  `project_ic`<>""   '));


            if($user_id!=''){
            $proj_qry=$this->db->query("SELECT distinct `project_no` FROM `projects` where `project_ic`='$user_id' and  `project_ic`<>'' ");
            $proj_qry_res=$proj_qry->result();
            $fitemdesc=array();
            foreach($proj_qry_res as $proj_qry_res_val)
            {
                $fitemdesc[]=" `product_code`='".$proj_qry_res_val->project_no."'";
            }
            if(count($fitemdesc)>0)
            {
                $cond.=" and (".@implode(" or ",$fitemdesc).")";
            }
        }


          if(count($fitemdesc)>0){
         $cond=$cond;

        $qry="SELECT * FROM `vnv_entry` WHERE `delete1`='0'  and  (`track_status`='2' or `track_status`='3') ".$cond;

          $query= $this->db->query($qry);
          return $query->result();
          }
         }
    }
    function getmmcruser()
    {
        $empcode=$this->session->userdata("user_id");
        $query="select * from `lom_history` where `status`='3' and 
            `assocaite`='".$empcode."' and `date` ='0000-00-00'  and `delete1`='0' order by `id` ASC";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getofvalues()
    {
        $master_team=$this->session->userdata("user_id");
        // "select * from `lom_newrequest` where `reqid` IN '".$reqid."' ";
        $query=$this->db->query("select * from `lom_newrequest` where  `typeofrequest`='1' and `master_team`='".$master_team."' and `reply`='0' ");
        $data = $query->result_array();
        return @count($data);
    }
    function getmmaruser()
    {
        $empcode=$this->session->userdata("user_id");
        $query="select * from `lom_alternate_history` h,`lom_alternate` a where h.`reqid`=a.`reqid` and 
            a.`typeofrequest`='2' and h.`status`='3' and 
            h.`assocaite`='".$empcode."' and h.`assocaite`=a.`empcode` and h.`date` ='0000-00-00'  and h.`delete1`='0' order by `id` ASC";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getmmauuser()
    {
        $empcode=$this->session->userdata("user_id");
        $query="select * from `lom_alternate_history` h,`lom_alternate` a where h.`reqid`=a.`reqid` and 
            a.`typeofrequest`='3' and h.`status`='3' and 
            h.`assocaite`='".$empcode."' and h.`date` ='0000-00-00'  and h.`delete1`='0' order by `id` ASC";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getucphodapprove()
    {
        $empcode=$this->session->userdata("user_id");
        $query="select * from `lom_alternate_history` h,`lom_alternate` a where h.`reqid`=a.`reqid` and 
            (a.`typeofrequest`='2' OR a.`typeofrequest`='3') and h.`status`='3' and h.`date` ='0000-00-00'  and h.`delete1`='3' and `assocaite`='".$empcode."' order by `id` ASC";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getdesinerreplyapproval()
    {
        $query="select *,h.`status` as hisstatus from `lom_alternate_history` h,`lom_alternate` a where h.`reqid`=a.`reqid` and 
            a.`typeofrequest`='2' and (h.`status`='DC' OR h.`status`='NC') and a.`status`='7'and h.`id`>6088   
            and h.`delete1`='2' order by `id` ASC";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getdesinerreplyapprovalmmau()
    {
        $query="select *,h.`status` as hisstatus from `lom_alternate_history` h,`lom_alternate` a where h.`reqid`=a.`reqid` and 
            a.`typeofrequest`='3' and h.`status`='DC' and a.`status`='6' and h.`id`>6088   
            and h.`delete1`='2' order by `id` ASC";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getdesignerlisthod()
    {   //and h.`ref_id` !='0'
        //and datediff(date('Y-m-d'),date('Y-m-d',strtotime(h.`timestamp`)))
        $empcode=$this->session->userdata("user_id");
        $query="select *,h.`timestamp` from `lom_alternate_history` h,`user_master` u where h.`status`='DA' 
            and h.`live`='0' and h.`date` ='0000-00-00'   
                and h.`delete1`='0' and u.`empcode`=h.`assocaite` and u.`mgr`='".$empcode."'  and h.`id`>6860 order by `reqid` ASC";
        //return $query->result();
        //$data = $this->db->query($query)->result_array();
        //return @count($data);
        $data = $this->db->query($query);
        $datanew=array();//print_r($data->result());
        foreach($data->result() as $bew){
            
            $p_days=$this->getnoofcompleteddays(date('Y-m-d',strtotime($bew->timestamp)),date('Y-m-d'));
           if($p_days>3){
               array_push($datanew,$bew->timestamp);
           }
        }
        return @count($datanew);
    }
    function getbomdatavatp()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='338' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1atp()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0'  and `type`='338' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataaatp()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='338' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatavsd()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='336' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdataasd()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='336' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatavsf()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='334' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1sf()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0' and `type`='334' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataasf()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='334' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdataaimsm()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='391' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdataaimsp()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='392' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdataapad()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='393' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdatavps()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='394' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();//echo @count($data);
       return @count($data);
    }
    function getbomdatav1ps()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0' and `type`='394' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataaps()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='394' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdatavfc()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='395' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1fc()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0' and `type`='395' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataafc()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='395' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdatavqp()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='396' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1qp()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0' and `type`='396' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataaqp()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='396' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdatavcpa()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='397' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1cpa()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0' and `type`='397' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataacpa()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='397' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdataved()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='399' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1ed()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0' and `type`='399' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataaed()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='399' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    function getbomdatavsop()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='379' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1sop()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0' and `type`='379' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataasop()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='379' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    
    function getbomdatavwd()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='335' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataawd()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='335' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1wd()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0'  and `type`='335' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatavwf()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '1' and 
              `drawing_bom_verifier`='".$empcode."' and `delete1`='0' and `type`='337' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdatav1wf()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0'  and `type`='337' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getbomdataawf()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '3' and 
              `drawing_bom_approval`='".$empcode."' and `delete1`='0'  and `type`='337' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getnoofcompleteddays($sdate,$edate)
    {
        $qry=$this->db->query("SELECT (count(*)-1) as diff FROM `yeasr_master` WHERE `hci` != 1 AND `dt` !=1 AND `dws` !='MOFF' AND 
                `date` BETWEEN '".$sdate."' AND '".$edate."' AND `loc`='MSFA'");
        foreach($qry->result() as $qry_list){
        return $qry_list->diff;
        }
    }
    function getalldatanew()
    {
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `qcc_registration` where  `hodapproved`='1' and `isapproved`='0' and `empcode` =".$empcode."  and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function getdesignerlisthodnew()
    {   
        $empcode=$this->session->userdata("user_id");
        /*$query="select *,h.`timestamp` from `lom_alternate_history` h,`user_master` u where h.`status`='DA' 
            and h.`live`='0' and h.`date` ='0000-00-00'  and h.`ref_id` !='0' 
                and h.`delete1`='0' and u.`empcode`=h.`assocaite` and u.`mgr`='".$empcode."'  group by `reqid` order by `reqid` ASC";*/
         $querynew="select `mgr` as mgr from `user_master` where `empcode`='".$empcode."' and `crnt_sts`=1";
         $qry=$this->db->query($querynew);
         foreach($qry->result() as $querylist);
         $query="select * from `lom_alternate_history` where (`status`='DA' OR `status`='DL') and `live`='0' and `date` ='0000-00-00' and `delete1`='0' 
                                  and `assocaite`='".$querylist->mgr."' and `id`>'8148'  order by `reqid` ASC";
        $data = $this->db->query($query)->result_array();
        
        return @count($data);
    }
    function getmmaruserfeedback()
    {
        $empcode=$this->session->userdata("user_id");

        // $query="select * from `lom_alternate_history` where `assocaite`='".$empcode."' and `status`='38' and `comments`='' and `delete1`='0' order by `id` ASC";
        // $data = $this->db->query($query)->result_array();
        // return @count($data);
        $testgd = $this->getArraytable('lom_alternate_history',' and `assocaite`="'.$empcode.'" and `status`="38" and `comments`="" and `delete1`="0"');
        $requstidsarr = array();
        foreach ($testgd as $key => $tvalue) {
            $checkforthreedaysrecrd = $this->getSingleRecord('lom_alternate_history',array('assocaite'=>$tvalue->assocaite,'reqid'=>$tvalue->reqid,'status'=>'1'),$order='');
             if(count($checkforthreedaysrecrd)>0){
                $checkforthreedays = date('Y-m-d',strtotime($checkforthreedaysrecrd->date));
                $threedays = date('Y-m-d', strtotime($checkforthreedays. ' + 3 days'));
                $todaydt = date('Y-m-d');
                 if($threedays>$todaydt){
                    $requstidsarr[]= $checkforthreedaysrecrd->reqid;
                 }
            }
        }
        $requstids=implode(",", $requstidsarr);
        if($requstids!=''){
            $data = $this->getArraytable('lom_alternate_history',' and `assocaite`="'.$empcode.'" and `status`="38" and `comments`="" and `delete1`="0" and `reqid` IN('.$requstids.')');
            return @count($data);
        }else{
            return 0;
        }


    }
    function getArraytable($table,$cond)
    {
        $query=$this->db->query("select * from `".$table."` where `delete1`='0'".$cond);
        return $query->result();
    }
    function getSingleRecord($table,$condition='',$order='')
  {
      if($condition=='' && $order=='')
    {
      return $this->db->select('*')->from($table)->get()->row();
    }
    else if($condition=='' && $order!='')
    {
      return $this->db->select('*')->from($table)->order_by($order['field'],$order['type'])->get()->row();
    }
    else if($condition!='' && $order=='')
    {
      return $this->db->select('*')->from($table)->where($condition)->get()->row();
    }
    else
    {
      return $this->db->select('*')->from($table)->where($condition)->order_by($order['field'],$order['type'])->get()->row();
    }
  }
    function getbomdatav1sd()
    { 
       //$this->load->model('drawing_tot_model'); 
       $empcode=$this->session->userdata("user_id"); 
       $qry="select * from `drawing_tot_bom_final` where `drawing_bom_status` = '2' and 
              `drawing_bom_verifier1`='".$empcode."' and `delete1`='0' and `type`='336' and  `drawing_bom_main_code` NOT LIKE 'BM-%'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
     function gettourHodlist()
    {
           $con='';
          $userid=$this->session->userdata("user_id");
          $query=$this->db->query("select * from `tour_adv_enty` where `track_sts`='1'  and `delete1`='0'  and `hod_code`='".$userid."' ".$con);
        return $query->result();
    }
    
      function get_ucp_list(){

    $cond="";

       $user_id=$this->session->userdata("user_id");
      if($user_id=='902216'){
     $qry="SELECT * FROM `vnv_entry` WHERE `delete1`='0'  and  (`track_status`='1' or `track_status`='8') and `type`='VNV'  and `type`<>'NVNV' ".$cond;
     $query= $this->db->query($qry);
          return $query->result();
     }else{

          


        if($user_id!=''){
             $sub_query=$this->db->query("SELECT distinct s.`uniq_slno` FROM `vnv_sub` s, `vnv_entry` m where s.`to_mail`='$user_id' and  m.`track_status`='10' and  s.`status`='10' ");
            $sub_query_res=$sub_query->result();
            $sub_uniqslno=array();
            foreach($sub_query_res as $sub_query_res_val)
            {
                $sub_uniqslno[]=" `uniq_slno`='".$sub_query_res_val->uniq_slno."'";
            }
            if(count($sub_uniqslno)>0)
            {
                $cond.=" and (".@implode(" or ",$sub_uniqslno).")";
            }
        }


          if(count($sub_uniqslno)>0){
         $cond=$cond;
          $qry="SELECT * FROM `vnv_entry` WHERE `delete1`='0'  and  `track_status`='10'  ".$cond;
          $query= $this->db->query($qry);
          return $query->result();
          }
         }

}
function getdesinerpcnapproval()
    {   $empcode=$this->session->userdata("user_id"); 
        $qry="select *,h.`status` as hisstatus from `lom_history` h,`lom_newrequest` a where h.`reqid`=a.`reqid` and 
            a.`typeofrequest`='4' and h.`status`='DA' and h.`live`='0' and h.`date` ='0000-00-00' and h.`assocaite`='".$empcode."' and h.`delete1`='0' order by `id` ASC";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    
    //ecm new version dashboard//
    
    
    
    function getrejectstatus()
    {
       $associate=$this->session->userdata("user_id"); $status="460";
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `userstatus`='464' and `associate`='".$associate."' and `delete1`='0' ";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getlinerejectstatus()
    {  
       $associate=$this->session->userdata("user_id"); $status="460";//$status="460";
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and (`userstatus`='465' OR `userstatus`='467' OR `userstatus`='469') and `associate`='".$associate."' and `delete1`='0' ";
       $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getbomstatus()
    {   $associate=$this->session->userdata("user_id"); 
        $query="select * from `ecr_v2_hsty` h,`ecr_v2_item` i where h.`requestno`=i.`requestno` and h.`lineitemno`=i.`itemno` and h.`status`='475' 
               and h.`comment`='' and i.`bomdesigner`='".$associate."' and h.`delete1`='0' group by i.`requestno` ";
        $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getestimationstatus()
    {   $associate=$this->session->userdata("user_id"); 
        $query="select * from `ecr_v2_hsty` h,`ecr_v2_item` i where h.`requestno`=i.`requestno` and h.`lineitemno`=i.`itemno` and h.`status`='791' 
               and h.`comment`='' and h.`associate`='".$associate."' and h.`delete1`='0'  group by h.`requestno`,h.`repeatid`";
        $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    function getproductstatus()
    {   $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));$status='503';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `lineitemno`='".$associate."' and `delete1`='0' ";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    } 
    function getplanningstatus()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));$status='504';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `reviewid`='".$associate."' and `delete1`='0' ";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function ecmdesinerlist()
    {
        $associate=$this->session->userdata("user_id");$status='524';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `associate`='".$associate."' and `delete1`='0' ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function ecmdesinerlist1()
    {
        $associate=$this->session->userdata("user_id");$status='535';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `associate`='".$associate."' and `delete1`='0' ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function getecadpost()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));$status='536';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `reviewid`='".$associate."' and `delete1`='0' ";
        $data = $this->db->query($query)->result_array();
        return @count($data);
    }
    function getidfstatus()
    {   $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));$status='555';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `lineitemno`='".$associate."' and `delete1`='0' ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function getplanningstatusfai()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));$status='600';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `reviewid`='".$associate."' and `delete1`='0' ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function getplanningstatusfai1()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));$status='601';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `reviewid`='".$associate."' and `delete1`='0' ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function ecmplist(){
        $cntarry=array();
        $this->load->model('ecm_db_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `ecr_v2_item` where  `header` LIKE '%".$empcode."%' and `details` NOT LIKE '%".$empcode."%' and `type`='4' and `changedesc`='0' and `delete1`='0' group by `requestno`,`header` ";
        //$data = $this->db->query($qry)->result_array();
        //return @count($data);
        $data = $this->db->query($qry);
        foreach($data->result() as $row){
            array_push($cntarry,$row->requestno);
        }
        return @count(array_unique($cntarry));
    }
    function ecmdraftlist($status){

        $this->load->model('ecm_db_model');
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `ecr_v2_main` where  `status`='".$status."' and `createdby`='".$empcode."' and `delete1`='0' order by `requestno` ";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
     
    function faidept()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_revw` where  `horizantal`='".$associate."' and `mmtag`='' and `delete1`='0' group by `requestno`,`horizantal`";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function faidesignermedept()
    {
        $mailtopro=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_revw` h,`ecr_v2_item` i where h.`requestno`=i.`requestno` and h.`reviewtype`=i.`itemno`  and i.`faidesigner`='".$mailtopro."' and i.`faidesinerfeedback`='' and i.`delete1`='0' group by i.`requestno` ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    
    function faincconfirmation()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_revw` where   `ncactive` ='1'  and `horizantal`='".$associate."' and `ncupdate` ='' and `delete1`='0' group by `requestno`,`horizantal`";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function planningconfirmation()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where `reviewid`='".$associate."' and `status` ='681' and `userstatus`='' and `comment` ='' and `delete1`='0' group by `requestno`,`repeatid`";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function materailconfirmation()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where `reviewid`='".$associate."' and `status` ='710' and `userstatus`='' and `comment` ='' and `delete1`='0'  group by `requestno`,`repeatid`";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function ecmenduserlist()
    {
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_hsty` where  `status`='726' and `userstatus`='' and `associate`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid` ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function ecmpdfuserlist()
    {
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_hsty` where  `status`='1516' and `userstatus`='' and `associate`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid` ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function inviewofimplist()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where  `status` IN (732,736) and `userstatus`='' and `reviewid`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid` ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    
    function ecmplanverification()
    {
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_hsty` where  `status`='940' and `userstatus`='' and `associate`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid` ";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function ecmiar()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where `reviewid`='".$associate."' and `status` ='956' and `userstatus`=''  and `delete1`='0' 
                group by `requestno`,`repeatid`";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function ecmiar1()
    {
        $associate=$this->session->userdata("user_id");
        //$query="select * from `ecr_v2_hsty` where `associate`='".$associate."' and `status` ='958' and `userstatus`=''  and `delete1`='0' 
        //        group by `requestno`,`repeatid`";
        $query="select * from `ecr_v2_item` where `header`='".$associate."' and `type` ='959' and `f9`=''  and `delete1`='0' 
                group by `header`,`requestno`,`itemcategory`";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function ecmiar2()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where `reviewid`='".$associate."' and `status` ='965' and `userstatus`=''  and `delete1`='0' 
                group by `requestno`,`repeatid`";
        $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function getreqdata()
    {  $status="813"; $associate=$this->session->userdata("user_id");
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`=''  and `associate`='".$associate."' and `delete1`='0'  order by `requestno` ASC ";
       $data = $this->db->query($query)->result_array();//echo @count($data);
        return @count($data);
    }
    function ecmauthrization($subtype,$type){

        $qry="select count(*) as count from `ecr_v2_mcat` where  `subtype` ='".$subtype."' and `type` in (".$type.") 
               and `delete1`='0' ";
        $query=$this->db->query($qry);
        foreach($query->result() as $row){
        return $row->count; }
    }
    function getbomstatusnew()
    {   
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_hsty` where  `status`='475' and `userstatus`='' and `associate`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid`";
        $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    
    
    //end of ecm version

    function getinspectioncnt()
    {   
        $hod=$this->session->userdata("user_id");
        $query="select * from `inspection_master` where `insp_approvalstatus`='0' and `insp_approval`='".@$hod."'";
        $data = $this->db->query($query)->result_array();
       return @count($data);
    }
    
    
    function getevalpending(){

          $con='';
          $userid=$this->session->userdata("user_id");
          $query=$this->db->query("select * from `main_tr` where `delete1`='0' and  `rating`='0' and  `date`>'2017-01-01' and  `req`='".$userid."' and `status`=5 ".$con);
         return $query->result();
     
}

     function updationList()
    {
        $con='';
          $userid=$this->session->userdata("user_id");
          $query=$this->db->query("select * from `main_tr` where `delete1`='0' and `tag_ass`='".$userid."' and `status`!=5 and  `status`!=4  ".$con);

          if($this->session->userdata("user_id")=="901109"){
                $query=$this->db->query("select * from `main_tr` where `delete1`='0' and   `status`=4   and `closed_app_sts`=1 ");
          }

        return $query->result();
    }


     function endpendlist()
    {
        $con='';
          $userid=$this->session->userdata("user_id");
          $query=$this->db->query("select * from `main_tr` where `delete1`='0' and `req`='".$userid."' and (`status`=8 or  `status`=11)".$con);

        return $query->result();
    }

        function getuserlist()
    {


      $userid=$this->session->userdata("user_id");

        $query=$this->db->query("select * from `main_tr_nd_usr` where `delete1`='0' and sts='1' and `rqstd_date`>'2019-01-01' and `rqstnr`='".$userid."' and  `tag_confirm_type`='2' ");

        //echo $this->db->last_query();
        //exit;
        return $query->result();
    }


          function get_edp_list()
 {
      $qry="SELECT * FROM `nc_generation` WHERE `status`!='9' and `hod_status`='1' and `edp_status`<>'1'  ";

    $query= $this->db->query($qry);

    return $query->result();
 }

  function get_nchod_list()
 {
      $qry="SELECT * FROM `nc_generation` WHERE `status`='8' and `status`!='9' and  `hod_status`<>'1'   ";

    $query= $this->db->query($qry);

    return $query->result();
 }
    
function getmaterialconf()
    {   
        $empcode=$this->session->userdata("user_id"); 
        $qry = "SELECT * FROM `lom_alternate_history` WHERE `status` = 'PC' AND `assocaite` != '' AND `date` = '0000-00-00' AND `comments` = '' AND `delete1`='0' AND `assocaite` LIKE '%".$empcode."%'  ORDER BY `reqid` ASC";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }

    function getlomhodApprov()
    {   
        $empcode=$this->session->userdata("user_id"); 
        $qry = "SELECT * FROM `lom_ntry` WHERE `hodapproved` = '0' AND `hod` = '".$empcode."' ORDER BY `slno` ASC";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }

     function tourbill_ext_admin(){
      $empcode = $this->session->userdata("user_id"); 
       $qry="select * from `tour_ext_bill_entry` where `status` = '12' and 
              `approved_to_be`='".$empcode."' and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function tourbill_ext_tl(){
      $empcode = $this->session->userdata("user_id"); 
       $qry="select * from `tour_ext_bill_entry` where `status` = '1' and 
              `approved_to_be`='".$empcode."' and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
      
    }
    function tourbill_ext_gl(){
      $empcode = $this->session->userdata("user_id"); 
       $qry="select * from `tour_ext_bill_entry` where `status` = '3' and 
              `approved_to_be`='".$empcode."' and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
      
    }
    function tourbill_ext_hod(){
      $empcode = $this->session->userdata("user_id"); 
       $qry="select * from `tour_ext_bill_entry` where `status` = '5' and 
              `approved_to_be`='".$empcode."' and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);

    }
    function tourbill_ext_acc1(){
      $empcode = $this->session->userdata("user_id"); 
       $qry="select * from `tour_ext_bill_entry` where `status` = '8' and 
              `approved_to_be`='".$empcode."' and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function tourbill_ext_acc2(){
      $empcode = $this->session->userdata("user_id"); 
       $qry="select * from `tour_ext_bill_entry` where `status` = '10' and 
              `approved_to_be`='".$empcode."' and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
      
    }
    function mtpl_feedback(){
       $empcode = $this->session->userdata("user_id"); 
       $qry= "select * from `mtpl_ntry` where `status` = '2' and `req`='".$empcode."' and `rating`='0' and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }
    function redtag_hod(){
       $empcode = $this->session->userdata("user_id"); 
       $qry= "select * from `igi_excess_ntry_lineitems` where `status` = '9' and `approved_to_be`='".$empcode."' and `delete1`='0'";
       $data = $this->db->query($qry)->result_array();
       return @count($data);
    }

    function getMMCount(){
      //$mm_list_count=0;
       $cond="";
        if($this->session->userdata("user_id")=='902034'||$this->session->userdata("user_id")=='900595'||$this->session->userdata("user_id")=='904756'){
            $docuemntcontrol="Y";
             $cond=" and (`category`='856' or `category`='857' or `category`='8924' or `category`='855')";
        }else{
            $docuemntcontrol="N";
            $cond=" and `category`<>'856' and `category`<>'857' and `category`<>'8924' and `category`<>'855'";
        }

        $query=$this->db->query("select * from `lom_newrequest` where `typeofrequest`='1' and (`status`='0' OR `status`='3') ".$cond." group by `unit_no` ");
        return count($query->result_array());
    }
    
    function AlternateUpdateCount(){
     $query=$this->db->query("select * from `lom_alternate` where `typeofrequest`='3' and (`status`='0' OR `status`='3') and `hodapproved`='1' and `dept`!='1319'  group by `unit_no` ");
        return count($query->result());
    }
    function PCNCount(){
       $query=$this->db->query("select * from `lom_newrequest` where `typeofrequest`='4' and (`status`='0' OR `status`='3' OR `status`='21') and `delete1`='0'");
        return count($query->result());
    }
    function AlternatepartRqst(){
       $query=$this->db->query("select * from `lom_alternate` where `delete1`='0' and `empcode`='".$this->session->userdata('user_id')."' and `typeofrequest`='2' and (`status`='0' or `status`='3') and `dept` ='1319' group by `unit_no`");
        return count($query->result());  
    }
    function NewCodeRqst(){
     $qry=$this->db->query("SELECT * FROM `lom_new_category_mas` where `delete1`='0'");
     return count($qry->result());
    }
    function getOnJob_count(){
        $trainingrecords=0;
        $hod=$this->session->userdata("user_id");
        $qry="select * from `training_on_job` where `hod_sts`='0' and `hod`='".$hod."'";
        $arr['training_data'] = $this->db->query($qry)->result_array();
         $trainingrecords=@count($arr['training_data']);
         return $trainingrecords;
    }
    function getInspectcount()
     {
            $inspect_entry_records_hod=0;
            $hod=$this->session->userdata("user_id");
            $qry="select * from `inspection_pdf_entry` where `hod_sts`='0' or `hod_sts`='2' and `hod`='".$hod."'";
            // print_r("select * from `inspection_pdf_entry` where `hod_sts`='0' and `hod_sts`='2' and `hod`='".$hod."'");
            $arr['inspect_data'] = $this->db->query($qry)->result_array();
            $inspect_entry_records_hod=@count($arr['inspect_data']);
            return $inspect_entry_records_hod;
    }
    function getInspectcountgl()
     {
            $inspect_entry_records_gl=0;
            $hod=$this->session->userdata("user_id");
            $qry="select * from `inspection_pdf_entry` where `hod_sts`='0' and `gl`='".$hod."'";
            $arr['inspect_data'] = $this->db->query($qry)->result_array();
            $inspect_entry_records_gl=@count($arr['inspect_data']);
            return $inspect_entry_records_gl;
     }
     function audit_rating()
    {    
    $user_id=$this->session->userdata("user_id");        
//       $qry="SELECT * FROM `audit_plan` WHERE `delete1`=0    and `release_to`=2  and `audit_type_id`<>5 and `audit_sts`=0 and (`auditor_empcode`='".$empcode."' || `secondary`='".$empcode."' )  ".$select;
        $qry="select * FROM `audit_plan` WHERE `delete1`= 0 AND `deligate`='".$user_id."' AND `final_submit`= 1 order by `timestamp` DESC" ;
        $query= $this->db->query($qry);
    return $query->result();
    }
}
?>