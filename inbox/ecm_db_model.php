<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of kanban_mat_model
 *
 * @author bg903916
 */
class ecm_db_model extends CI_Model
{
    function __construct() 
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('upload');
        $this->load->library('utilities');
    }
    function category($type)
    {
       $query=$this->db->query('select `main`,`category`,`subtype`,`shortcutname` from `ecr_v2_mcat` where `delete1`="0" and `type`="'.$type.'" and `company_code`="1000" and `main` != "534"  order by `category` ASC');
       // exit;
        return $query->result();
    }
    function enabledcategory($main)
    {
       $query=$this->db->query('select `enabled` from `ecr_v2_mcat` where   `main`="'.$main.'" and `company_code`="1000" order by `category` ASC');
       foreach($query->result() as $row){
       return $row->enabled;}
    }
    function projects()
    {
       $query=$this->db->query('select `project_no`,`project` from `projects` where `delete1`="0" and `ecm_sts`="ECM" order by `project` ASC');
        return $query->result();
    }
    function projectsnew()
    {
       $query=$this->db->query('select `pid`,`pname` from `ecr_v2_pdcd` where `delete1`="0" and `pchild`="0" order by `pname` ASC');
        return $query->result();
    }
    function projectssubnew($pchild)
    {
       $query=$this->db->query('select `pid`,`pname` from `ecr_v2_pdcd` where `delete1`="0" and `pchild`="'.$pchild.'" order by `pname` ASC');
        return $query->result();
    }
    function emp_master()
    {
       $query=$this->db->query('select `empcode`,`empname` from `user_master` where `delete1`="0" and `crnt_sts`="1"  order by `empname` ASC');
        return $query->result();
    }
    function loc_master()
    {
       $query=$this->db->query('select `loccode`,`locname` from `location_master` where `delete1`="0"   order by `locname` ASC');
        return $query->result();
    }
    function getDepartments($loc)
    {
        $query=$this->db->query("select distinct(`deptcode`),`deptname` from `dept_master` where `loc`='".$loc."' order by `deptname`");
        return $query->result();
    }
    function dept_users($dept)
    {
       $query=$this->db->query('select `empcode`,`empname` from `user_master` where `delete1`="0" and `crnt_sts`="1"  and `department`="'.$dept.'" order by `empname` ASC');
        return $query->result();
    }
    function dept_master()
    {
       $query=$this->db->query('select `empcode`,`empname` from `user_master` where `delete1`="0" and `crnt_sts`="1"  order by `empname` ASC');
        return $query->result();
    }
    function getMaterialDesc()
    {
        $mat=$this->input->post('matcode');
        $matdesc=$this->input->post('matdesc');
        
        $cond="";
        if($this->input->post('matcode')!=''){
            $cond.=" and `productcode` LIKE '%".$this->input->post('matcode')."%'";
            }
            if($this->input->post('matdesc')!=''){
                $cond.=" and `shorttext` LIKE '%".$this->input->post('matdesc')."%'";
            }
        
        if($this->input->post('mattable')=='2'){
            $tablename="product_master";
            
        }else{
            $tablename="ecr_v2_docs";
        }
        $query=$this->db->query('select * from '.$tablename.' where `productcode` !="" '.$cond.' ');
        return $query->result();
    }
    function doctypeecm($productcode){
        $query=$this->db->query("select `resp` from `ecr_v2_docs` where `productcode`='".$productcode."'");
        foreach($query->result() as $row){
        return $row->resp;}
    }
    function insertintotable($array=array(),$table)
    {
         $this->db->insert($table,$array);
         return $this->db->insert_id();
    }
    function insertintohis($array=array(),$table)
    {
         $this->db->insert($table,$array);
         return $this->db->insert_id();
    }
    function ecmupdate($post_array,$requestno)
    {
      // echo "hiee";
        if(!empty($requestno)){
        $this->db->where('requestno',$requestno);
        $this->db->update('ecr_v2_main',$post_array);
        }
    }
    function getHodSts($requestno){
      $query=$this->db->query('select `hod_aprl_sts`,`hod_code` from `ecr_v2_main` where `requestno` ="'.$requestno.'"');
        return $query->row_array();
    }
    function ecmreviewupdate($post_array,$reviewidecad)
    {
        if(!empty($reviewidecad)){
        $this->db->where('reviewid',$reviewidecad);
        $this->db->update('ecr_v2_revw',$post_array);
        }
    }
    function ecmsubupdate($post_array,$itemno)
    {
        if(!empty($itemno)){
        $this->db->where('itemno',$itemno);
        $this->db->update('ecr_v2_item',$post_array);
        }
    }
    function ecmsubupdatestock($post_array,$requestno,$type,$docno)
    {
        if(!empty($requestno) && !empty($type) && !empty($docno)){
            $this->db->where('requestno',$requestno);
            $this->db->where('type',$type);
            $this->db->where('docno',$docno);
            $this->db->update('ecr_v2_item',$post_array);
        }
    }
    function getrequest($requestno)
    {
       $query="select * from `ecr_v2_main` where  `requestno`='".$requestno."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getSelectionValue($main)
    {
        $query=$this->db->query("select `category` from `ecr_v2_mcat` where `main`='".$main."'");
        foreach($query->result() as $row){
        return $row->category;}
    }
    function getSelectionmainValue($main)
    {
        $query=$this->db->query("select `main` from `ecr_v2_mcat` where `shortcutname`='".$main."'");
        foreach($query->result() as $row){
        return $row->main;}
    }
    function getSelectiontypeValue($subtype)
    {
        $query=$this->db->query("select `category` from `ecr_v2_mcat` where `subtype`='".$subtype."'");
        foreach($query->result() as $row){
        return $row->category;}
    }
    function getSelectiontypeValueshort($subtype)
    {
        $query=$this->db->query("select `shortcutname` from `ecr_v2_mcat` where `subtype`='".$subtype."'");
        foreach($query->result() as $row){
        return $row->shortcutname;}
    }
    function getindividualitemlist($itemno)
    {
       $query="select * from `ecr_v2_item` where  `itemno`='".$itemno."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getindividualitemlist2($itemno)
    {
       $query="select * from `ecr_v2_item` where  `itemno`='".$itemno."' and `ivimpact3`='776' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getitemlist($requestno,$type)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function updateDataHod($table,$cond,$data)
    {
        $this->db->where($cond);
        $this->db->update($table,$data);
    }
    function insertdata($array=array(),$table){
         $this->db->insert($table,$array);
         return $this->db->insert_id();
    }
    function gethod_cmts($datareq){
      $query="select * from `ecr_v2_main` where `requestno`='".$datareq."' and `delete1`='0'";
      $qry=$this->db->query($query);
        return $qry->result();
    }
    function getassitemlist($requestno,$type,$header)
    {
       $query=$this->db->query("select count(*) as CNT from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."' and `header`='".$header."' and `delete1`='0' ");
       foreach($query->result() as $row){
       return $row->CNT; }
    }
    function getfaiassitemlist($requestno,$type,$header)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type) and `header`='".$header."' and `delete1`='0' ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getfaiassitemlistnew($requestno,$type,$header,$lineitemno)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type) and `itemno` IN (".$lineitemno.") and `header`='".$header."' and `delete1`='0' ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getinitemlist($requestno,$type)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type) and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist2($requestno,$type)
    {
       $associate=$this->session->userdata("user_id"); 
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type) and `faidesigner` ='".$associate."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist3($requestno,$type)
    {
       $query="select *,i.`type` as rtype from `ecr_v2_item` i,`ecr_v2_revw` r  where i.`f5`=r.`reviewid` and i.`requestno`='".$requestno."' and i.`type` IN ($type) and i.`f4`='461' 
               and (i.`revno`='537' OR i.`revno`='538'  OR i.`revno`='1572' OR i.`revno`='1573'  OR i.`revno`='1574')  and  i.`delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist4($requestno,$type)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type) and `f4`='0' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist5($requestno,$type)
    { 
       $query="select *,i.`type` as rtype from `ecr_v2_item` i,`ecr_v2_revw` r where i.`f5`=r.`reviewid` and i.`requestno`='".$requestno."' and i.`type` IN ($type) and i.`f4`='461' and
                `implementation`='0' and i.`delete1`='0' and (r.`reviewoutcome`='495' OR r.`reviewoutcome`='815')";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist6($requestno,$type,$implementation)
    {
       $query="select *,i.`type` as rtype,i.`timestamp` as timestamp from `ecr_v2_item` i,`ecr_v2_revw` r where i.`f5`=r.`reviewid` and i.`requestno`='".$requestno."' and i.`type` IN ($type) and i.`f4`='461' and 
               i.`implementation`='".$implementation."' and i.`delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist7($requestno,$type,$implementation)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type)   and `implementation`='".$implementation."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist8($requestno,$type,$f5)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type) and `f5`='".$f5."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist9($requestno,$type)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type) and `activites`='380' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getinitemlist10($requestno,$type,$field,$valuenew)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN ($type) and `".$field."`='".$valuenew."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getnewinitemlist($requestno,$type)
    {
       $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id")); 
       $query="select * from `ecr_v2_item` i,`ecr_v2_revw` r where  r.`requestno`=i.`requestno` and r.`reviewtype`=i.`itemno` and r.`horizantal`='".$associate."' and r.`requestno`='".$requestno."' and i.`type` IN ($type) and r.`delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getfainewinitemlist($requestno,$type)
    {
       $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id")); 
       $query="select * from `ecr_v2_item` i,`ecr_v2_revw` r where  r.`requestno`=i.`requestno` and r.`reviewtype`=i.`itemno` and r.`horizantal`='".$associate."' and r.`requestno`='".$requestno."' and r.`ncactive`='1' and i.`type` IN ($type) and i.`delete1`='0' order by i.`type` ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getnewinitemlist1($reviewtype)
    {
       $query="select * from `ecr_v2_revw` where `reviewtype`='".$reviewtype."' and `delete1`='0' order by `impactattach` ASC";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getlineitemlist($requestno,$type,$reject,$lineitemno)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."' and `activites`='".$reject."' and `itemno` in (".$lineitemno.") and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getreviewitemlist($requestno)
    {
       $query="select * from `ecr_v2_revw` where  `requestno`='".$requestno."'   and `delete1`='0' and (`mailtopro` ='5' OR `mailtopro` ='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getreviewiditemlist($requestno,$reviewtype,$reviewid)
    {
      $query="select * from `ecr_v2_revw` where  `requestno`='".$requestno."'  and `reviewtype`='".$reviewtype."' and `reviewid`='".$reviewid."' and `delete1`='0'  order by `reviewid` desc ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getreviewiditemlistlastest($requestno,$reviewtype)
    {
      $query="select * from `ecr_v2_revw` where  `requestno`='".$requestno."'  and `reviewtype`='".$reviewtype."'  and `delete1`='0'  order by `reviewid` asc ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getditemlist($requestno,$type,$vmeedit)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."' and `delete1`='".$vmeedit."' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getsubitemlist($header,$type)
    {
       $query="select * from `ecr_v2_item` where  `header`='".$header."' and `type`='".$type."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getdupitemlist($itemno)
    {
       $query="select * from `ecr_v2_item` where  `itemno`='".$itemno."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getdupaitemlist($docno)
    {
       $query="SELECT `requestno` FROM `ecr_v2_main` WHERE `status` = '0' AND `requestno` IN ( SELECT requestno
           FROM `ecr_v2_item` WHERE `docno` = '".$docno."' AND `delete1` = '0')";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function getprojectname($projectid)
    {
       $query=$this->db->query("select `project` from `projects` where `delete1`=0 and `project_no`='".$projectid."'");
       foreach($query->result() as $row)
        {
            return $row->project;
        }
    }
    function getprojectnamenew($projectid)
    {
       $query=$this->db->query("select `pname` from `ecr_v2_pdcd` where `delete1`=0 and `pid`='".$projectid."'");
       foreach($query->result() as $row)
        {
            return $row->pname;
        }
    }
    
    function updateinos($itemno)
    {
       $qry=$this->db->query("update `ecr_v2_item` set `delete1`='2' WHERE `itemno`='".$itemno."' ");//
    }
    function updateinosall($requestno)
    {
       $qry=$this->db->query("update `ecr_v2_item` set `delete1`='2' WHERE `requestno`='".$requestno."' and `type` !='5' ");//
    }
    function empdetails_master($empcode)
    {
      $query=$this->db->query('select `empcode`,`empname`,`department`,`loc` from `user_master` where `delete1`="0" and `crnt_sts`="1" and `empcode`="'.$empcode.'"  order by `empcode` ASC');
        return $query->result();
    }
    function getmcodeno($mat,$table)
    {   
        $query=$this->db->query("select `shorttext`,`uom`,`resp`,`revno` from ".$table." where   `productcode`='".$mat."'");
        foreach($query->result() as $row){
        return $row->shorttext.'$'.$row->uom.'$'.$row->resp.'$'.$row->revno;}
    }
    function getshortcutnameValue($main)
    {
        $query=$this->db->query("select `shortcutname` from `ecr_v2_mcat` where `main`='".$main."'");
        foreach($query->result() as $row){
        return $row->shortcutname;}
    }
    function ecmdraftlist($status){
        $empcode=$this->session->userdata("user_id");
        $qry="select * from `ecr_v2_main` where  `status`='".$status."' and `createdby`='".$empcode."' and `delete1`='0' order by `requestno` ";
        $data = $this->db->query($qry)->result_array();
        return @count($data);
    }
    function ecmlogiclist($logicindexid,$logicreferenceid){

        $qry="select count(*) as count from `ecr_v2_logc` where  `logicindexid` IN (".$logicindexid.") and `logicreferenceid`='".$logicreferenceid."' and `delete1`='0' order by `logicid` ";
        $query=$this->db->query($qry);
        foreach($query->result() as $row){
        return $row->count; }
    }
    function ecmlogic3list($logicindexid,$logicreferenceid1,$logicreferenceid2){

        $qry="select count(*) as count from `ecr_v2_logc` where  `logicindexid` IN (".$logicindexid.") AND (`logicreferenceid`='".$logicreferenceid1."' OR `logicreferenceid`='".$logicreferenceid2."') and `delete1`='0' order by `logicid` ";
        $query=$this->db->query($qry);
        foreach($query->result() as $row){
        return $row->count; }
    }
    function ecmform($formref,$type){

        $qry="select * from `ecr_v2_fip` where  `formref`='".$formref."' and `type`='".$type."'  and `delete1`='0' order by `orderby` ASC";
        $query = $this->db->query($qry);
        return $query->result();
    }
    function ecmfield($fieldid){

        $query=$this->db->query("select * from `ecr_v2_hmf` where  `fieldid`='".$fieldid."'  and `delete1`='0'");
        foreach($query->result() as $row){
        return $row->fieldtype; }
    }
    function getfieldValue($requestno,$formid)
    {
        $query=$this->db->query("select * from `ecr_v2_trns` where `requestno`='".$requestno."' and `formid` ='".$formid."' and `delete1` ='0' order by `trnsid` ASC ");
        return $query->result();
    }
    function getdeleteValue($requestno,$array_val)
    {
        $query=$this->db->query("update `ecr_v2_trns` set `delete1`='1' where `formid` IN ($array_val) and `requestno` ='".$requestno."' and `delete1` ='0'");
    }
    function getitemValue($requestno,$implementation,$array_val)
    {
        $query=$this->db->query("update `ecr_v2_item` set `implementation`='".$implementation."' where `itemno` IN ($array_val) and `requestno` ='".$requestno."' and `delete1` ='0'");
    }
    function getfieldValuemulti($requestno,$formid)
    {
        $query=$this->db->query("select `comments` from `ecr_v2_trns` where `requestno`='".$requestno."' and `formid` ='".$formid."' and `delete1` ='0' order by `trnsid` ASC ");
        return $query->result();
    }
    function getFileContentPrs($trnsid,$field)
    {
        $query=$this->db->query("select `".$field."` AS result from `ecr_v2_trns` where `trnsid`='".$trnsid."' and `delete1`='0' ");
        foreach($query->result() as $row){
            return $row->result;
        }
    }
    function getHisdatacount($requestno,$form)
    {
        $query=$this->db->query("select trassno from `ecr_v2_trns` where `requestno`='".$requestno."' and `meexeu`='".$form."' and  `delete1` IN (0,1) group by trassno order by `trassno` ASC ");
        return $query->result();
    }
    function getHisdata($requestno,$form,$trassno,$formid)
    {
        $query=$this->db->query("select comments from `ecr_v2_trns` where `requestno`='".$requestno."' and  `trassno`='".$trassno."' and  `formid`='".$formid."' and `delete1` IN (0,1) order by trnsid 	 ASC");
        foreach($query->result() as $row){
            return $row->comments;
        }
    }
    function ecmsubhisupdate($post_array,$hid)
    {
        if(!empty($hid)){
        $this->db->where('hid',$hid);
        $this->db->update('ecr_v2_hsty',$post_array);
        }
    }
    function ecmsubhisallupdate($requestno,$repeatid)
    {
        $qry=$this->db->query("update `ecr_v2_hsty` set `delete1`='0',`date`=NOW() WHERE `requestno`='".$requestno."' and `delete1`='2' and `status`='535' and `comment`='' and `reviewid`='0' and `repeatid`='".$repeatid."' ");//
    }
    function getplanningstatus1($requestno,$status,$associate,$reviewtype)
    {
        $query="select count(*) as cnt from `ecr_v2_hsty` where `requestno`='".$requestno."' and `status`='".$status."' and `comment`='' and  `reviewid`='".$associate."' and `repeatid`='".$reviewtype."' and `delete1`='0' order by `hid` ASC ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmsubhisallupdate1($requestno,$repeatid,$empcode)
    {
        $qry=$this->db->query("update `ecr_v2_hsty` set `delete1`='0',`date`=NOW() WHERE `requestno`='".$requestno."' and `delete1`='2' and `status`='535' and `comment`='' and `reviewid`='0' and `repeatid`='".$repeatid."' and `associate`='".$empcode."' ");//
    }
    function getrejectstatus($requestno,$reviewid,$status)
    {
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `reviewid`='".$reviewid."' and `requestno`='".$requestno."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getecadstatus($requestno,$repeatid,$status)
    {
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `repeatid`='".$repeatid."' and `requestno`='".$requestno."' and (`delete1`='0' OR `delete1`='2') ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getecadstatus1($requestno,$repeatid,$status)
    {
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `repeatid`='".$repeatid."' and `requestno`='".$requestno."' and `reviewid` ='' and `comment` ='' and (`delete1`='0' OR `delete1`='2') ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function gethidrejectstatus($hid)
    {
       $query="select * from `ecr_v2_hsty` where  `hid`='".$hid."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getbomitemlist($requestno,$type,$bomdesigner)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."' and `bomdesigner`='".$bomdesigner."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getlinestatus($lineitemno)
    {        
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `lineitemno`='".$lineitemno."' and `userstatus`='0' and `delete1`='0' ");
       foreach($query->result() as $row){
            return $row->hid;
       }
    }
    function getlinestatuslist($lineitemno,$repeatid)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `lineitemno`='".$lineitemno."' and `userstatus`='0' and `repeatid`='".$repeatid."' and `delete1`='0' ");
       foreach($query->result() as $row){
            return $row->hid;
       }
    }
    function getlinedata($lineitemno)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `lineitemno`='".$lineitemno."' and `userstatus` !='' and `delete1`='0' order by `hid` desc LIMIT 0,1");
       return $query->result();
    }
    function getreviewbriditemlist($requestno,$reviewtype,$reviewid)
    {
       $query="select * from `ecr_v2_revw` where  `requestno`='".$requestno."'  and `reviewtype`='".$reviewtype."'  and `reviewid`='".$reviewid."' and `delete1`='0'  order by `reviewid` desc ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getfaireviewbriditemlist($horizantal,$reviewtype)
    {
       $query="select * from `ecr_v2_revw` where  `horizantal`='".$horizantal."'  and `reviewtype`='".$reviewtype."'  and `delete1`='0'  ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getmefaireviewbriditemlist($reviewtype)
    {
       $query="select * from `ecr_v2_revw` where `reviewtype`='".$reviewtype."'  and `delete1`='0'  ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getncmefaireviewbriditemlist($reviewtype)
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
       $query="select * from `ecr_v2_revw` where `reviewtype`='".$reviewtype."' and `horizantal`='".$associate."'  and `delete1`='0'  ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getecadstats($status,$associate,$requestno,$repeatid)
    {
        $query=$this->db->query("select count(*) as CNT from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `repeatid`='".$repeatid."'  and `status`='".$status."' and `comment`='' and `reviewid`='".$associate."' and `delete1`='0'");
        foreach($query->result() as $row){
            return $row->CNT;
       }
    }
    function getecaddesigneractive($status,$requestno,$repeatid,$delete1)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."' and `repeatid`='".$repeatid."' and `comment` !='' and `reviewid` !='' and `delete1`='".$delete1."'");
        return $query->result();
    }
    function getecaddesigneractive1($status,$requestno,$repeatid,$delete1)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."' and `repeatid`='".$repeatid."' and `comment` ='' and `reviewid` ='' and `delete1`='".$delete1."'");
        return $query->result();
    }
    function getlineitemlistcmt($requestno,$type,$revno,$implementation)
    {
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."' and `revno`='".$revno."' and `implementation`='".$implementation."' and `delete1`='0'   order by `timestamp` ASC";
       $qry=$this->db->query($query);
        return $qry->result();
    }function getlineitemlistcmt1($requestno,$type,$revno,$implementation,$empcode)
    {
        $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."' and `revno`='".$revno."' and `implementation`='".$implementation."' and `header`='".$empcode."' and `delete1`='0'   order by `itemno` DESC limit 0,1";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function gethistorydesigner($status,$requestno)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."' and `delete1`='0'");
        return $query->result();
    }
    function gethistorydesignerlist($status,$requestno)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."' and `delete1`='0'");
        return $query->result();
    }
    function getrevlineitemlistcmt($requestno,$type,$revno)
    {
       $query=$this->db->query("select count(*) as CNT from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."' and `revno`='".$revno."' and `delete1`='0' ");
       foreach($query->result() as $row){
            return $row->CNT;
       }
    }
    function getmaterailarrange($reviewtype,$mailtopro)
    {
       $query="select * from `ecr_v2_revw` where `reviewtype`='".$reviewtype."' and `delete1`='0' and `mailtopro`='".$mailtopro."' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getplanningdata($requestno,$field,$valuenew)
    {  //if($itemList->itemcategory=='151' || $itemList->header=='12'){ $field,$valuenew and `".$field."`='".$valuenew."'
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."'  and `delete1`='0' and (`header` ='12' OR `itemcategory`='151' OR `type` ='2') and `".$field."`='".$valuenew."' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getplanningdataft($requestno,$field,$valuenew,$repeatid)
    {  //if($itemList->itemcategory=='151' || $itemList->header=='12'){ $field,$valuenew and `".$field."`='".$valuenew."'
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."'  and `delete1`='0' and (`header` ='12' OR `itemcategory`='151' OR `type` ='2') and `".$field."`='".$valuenew."' and `planningcycle`='".$repeatid."'";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getplanningdataftv($requestno,$field,$valuenew,$repeatid)
    {  //if($itemList->itemcategory=='151' || $itemList->header=='12'){ $field,$valuenew and `".$field."`='".$valuenew."'
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."'  and `delete1`='0' and (`header` ='12' OR `itemcategory`='151' OR `type` ='2') and `".$field."`='".$valuenew."' and `vplanningcycle`='".$repeatid."'";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getiar($requestno,$type,$itemcategory,$empcode)
    {  //if($itemList->itemcategory=='151' || $itemList->header=='12'){ $field,$valuenew and `".$field."`='".$valuenew."'
       $sty="";
       if($empcode==1){
           $hearder=$this->session->userdata("user_id");
           $sty="and `header`='".$hearder."'";
       }
       $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."'  and `delete1`='0' ".@$sty." and `type`='".$type."' and `itemcategory`='".$itemcategory."'";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getiarlist($requestno,$type,$itemcategory)
    {  
        $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."'  and `delete1`='0' and `type`='".$type."' and `itemcategory`='".$itemcategory."' 
               and `header`!='777777' group by `header`";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function plancategory($type,$notin)
    {
        $query=$this->db->query('select `main`,`category`,`subtype` from `ecr_v2_mcat` where `delete1`="0" and `type`="'.$type.'" and `main` NOT IN ('.$notin.') and `company_code`="1000" order by `category` ASC');
        return $query->result();
    }
    function gethistoryplanning($status,$requestno)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status` IN (".$status.") and `delete1`='0' order by `repeatid`,`date` ASC");
        return $query->result();
    }
    function getlatestdeptstatus($requestno)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and (`status`='681' OR `status`='710') and `delete1`='0' order by `hid` DESC limit 0,1");
        return $query->result();
    }
    function getenduseritemlist($requestno,$status,$repeatid)
    {
       $associate=$this->session->userdata("user_id");
       $query="select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `status`='".$status."' and `associate`='".$associate."'  and `delete1`='0' and
                `repeatid`='".$repeatid."' order by `date` ASC";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getendusersubitemlist($requestno,$lineitemno)
    {       
       $query="select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and (`lineitemno`='".$lineitemno."' OR `lineitemno`='') and `status` IN (725,726) and `delete1`='0'";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getprodusersubitemlist($requestno,$lineitemno)
    {      
       $query="select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and (`lineitemno`='".$lineitemno."' OR `lineitemno`='') and `status` IN (1515,1516) and `delete1`='0'";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getivoiitemlist($requestno,$status,$repeatid)
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if($associate==1319 || $associate==1320 || $associate==1321){
          $reviewid ="and `reviewid` LIKE '%".$associate."%'";
        }else{
          $reviewid ="and `reviewid`='".$associate."'";
        }
        $query="select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `status` IN (".$status.") ".$reviewid." and `delete1`='0' and `repeatid`='".$repeatid."' and `userstatus`='' order by `date` ASC";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function getivoisubitemlist($requestno,$lineitemno)
    {       
       $query="select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `lineitemno`='".$lineitemno."' and `status` IN (731,732,736) and (`delete1`='0' OR `delete1`='2') order by `date` ASC";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getivoisubitem_inviewimple($requestno,$lineitemno)
    {       
       $query="select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `lineitemno`='".$lineitemno."' and `status` IN (731,732,736) and `userstatus`<>'0' and (`delete1`='0' OR `delete1`='2') and `attachment`<>'' order by `date` ASC";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getmailindex($mailid)
    {
       $query="select * from `ecr_v2_mail` where  `mailid`='".$mailid."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getmaillist()
    {
       $query="select * from `ecr_v2_mail` where   `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmmailupdate($post_array,$itemno)
    {
        if(!empty($itemno)){
        $this->db->where('mailid',$itemno);
        $this->db->update('ecr_v2_mail',$post_array);
        }
    }
    function emp_mailmaster($empcode)
    {
       $query=$this->db->query('select `empcode`,`empname`,`mail_id` from `user_master` where `delete1`="0" and `crnt_sts`="1" and `empcode`="'.$empcode.'"  order by `empname` ASC');
        return $query->result();
    }
    function emp_randdmailmaster()
    {
       $query=$this->db->query('select `empcode`,`empname`,`mail_id` from `user_master` where `delete1`="0" and `crnt_sts`="1" and `loc`="MSDC" or `loc`="MSR2"   order by `empname` ASC');
        return $query->result();
    }
    function projectsassigning($project)
    {
       $query=$this->db->query('select * from `ecr_v2_pdcd` where `delete1`="0" and `pid`="'.$project.'" order by `pid` ASC');
        return $query->result();
    }
    function checkpcbitem($requestno,$action)
    {
        if($action=='492'){ 
           $query=$this->db->query('select count(*) as CNT from `ecr_v2_hsty` where `delete1`="0" and `status`="504" and `comment` !="" and `requestno`="'.$requestno.'" ');
           foreach($query->result() as $qty);
           if($qty->CNT>0){
               $query=$this->db->query('select count(*) as CNT from `ecr_v2_hsty` where `delete1`="0" and `status`="503" and `comment` !=""  and `requestno`="'.$requestno.'"');
               foreach($query->result() as $qty);
               if($qty->CNT>0){
                   return 1;
                }
               else{
                   return 0;
               }
           }else{
               return 0;
           }
       }elseif($action=='488'){ 
           $query=$this->db->query('select count(*) as CNT from `ecr_v2_hsty` where `delete1`="0" and `status`="504" and `comment` ="" and `requestno`="'.$requestno.'" ');
           foreach($query->result() as $qty);
           if($qty->CNT>0){ 
               return 0;
           }else{
               return 1;
           }
       }
    }
    function getestimationitemlist($requestno,$type,$bomdesigner,$repeatid)
    {
       $query="select * from `ecr_v2_hsty` h,`ecr_v2_item` i where h.`requestno`=i.`requestno` and i.`requestno`='".$requestno."' and h.`lineitemno`=i.`itemno` and h.`status`='791' 
               and h.`comment`='' and h.`associate`='".$bomdesigner."' and h.`delete1`='0' and i.`type`='".$type."' and h.`repeatid`='".$repeatid."'";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getestimationdata($lineitemno,$requestno,$status)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `lineitemno`='".$lineitemno."' and `status` ='".$status."' and
                `delete1`='0' order by `hid` desc LIMIT 0,1");
       return $query->result();
    }
    function getestimationdataplan($lineitemno,$requestno,$status,$reviewid,$repeatid)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `repeatid`='".$repeatid."' and `reviewid`='".$reviewid."' and `requestno`='".$requestno."' and `lineitemno`='".$lineitemno."' and `status` ='".$status."' and
                `delete1`='0' order by `hid` desc LIMIT 0,1");
       return $query->result();
    }
    function getestimationdataplan2($lineitemno,$requestno,$status,$repeatid)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `repeatid`='".$repeatid."' and (`reviewid` IN(1319,1320,1321) or `reviewid`='1319,1320,1321') and `requestno`='".$requestno."' and `lineitemno`='".$lineitemno."' and `status` ='".$status."' and
                `delete1`='0' order by `hid` desc LIMIT 0,1");
       return $query->result();
    }
    function getestimationdataplanrev($lineitemno,$requestno,$status,$userstatus,$repeatid)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `repeatid`='".$repeatid."' and `requestno`='".$requestno."'and `userstatus` ='".$userstatus."' and `lineitemno`='".$lineitemno."' and `status` ='".$status."' and
                `delete1`='0' order by `hid` desc LIMIT 0,1");
       return $query->result();
    }
    function getreviewidtocheck($requestno,$reviewtype,$reviewoutcome)
    {
         
       $queryst="select count( * ) AS cnt from `ecr_v2_revw` where  `requestno`='".$requestno."'  and `reviewtype`='".$reviewtype."' and `reviewoutcomesub` 
              LIKE '%436%' and `reviewoutcome` = '".$reviewoutcome."' and `delete1`='0'  order by `reviewid` desc ";
       $query=$this->db->query($queryst);
       foreach($query->result() as $qty);
       return $qty->cnt;
    }
    function updateemp($hid)
    {
        $query=$this->db->query("update `ecr_v2_hsty` set `delete1`='1' where `hid` ='".$hid."' and `delete1` ='2'");
    }
    function ecmsubhischupdatenew($post_array,$reviewid,$hid)
    {
        if(!empty($reviewid) && !empty($hid)){
        $this->db->where('hid',$hid);
        $this->db->where('reviewid',$reviewid);
        $this->db->update('ecr_v2_hsty',$post_array);
        }
    }
    
    function ecmcommonmail($requestno,$mailid)
    {
        $getAdminList=$this->getrequest($requestno); //to get all records under HOD  from db
        foreach($getAdminList as $list);
                
        $getmailAdminList=$this->getmailindex($mailid); //to get all records under HOD  from db
        foreach($getmailAdminList as $listmail);
                
        $projects=array();
        $getitemList=$this->getitemlist($requestno,'4'); //to get all records under HOD  from db
        foreach($getitemList as $itemList){
            array_push($projects,$this->getprojectname($itemList->itemcategory));
        }
                      
        $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
        $to=$listmail->to;
        $cc=$listmail->cc;
        $bcc=$this->employeedetails->getMailId(903916);
        $subject=$listmail->subject.' - '.date('m',strtotime($list->timestamp)).date('y',
                strtotime($list->timestamp))." - ".$list->ecrno." - ".
                $this->getshortcutnameValue($list->descipline).' - '.join(',',$projects);
                $body='';
                $body.='<html><body style="background-color: #F8F8FF; ">';
                $body.="<pre>".$listmail->body."</pre>";
                $body.='Regards,<br>';
                $body.=$this->employeedetails->getName($this->session->userdata("user_id")).".";
                $body.='</body></html>';
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                    if(!empty($to)){
                    $this->utilities->sendingmail($mailArray);
                    }		
                    unset($to,$cc,$bcc,$subject,$body);
    }
    function ecmcommonmailtabledata($requestno,$mailid){
                
                $getAdminList=$this->getrequest($requestno); //to get all records under HOD  from db
                foreach($getAdminList as $list);
                
                $getmailAdminList=$this->getmailindex($mailid); //to get all records under HOD  from db
                foreach($getmailAdminList as $listmail);
                
                
                $projects=array();
                $getitemList=$this->getitemlist($requestno,'4'); //to get all records under HOD  from db
                      foreach($getitemList as $itemList){
                          array_push($projects,$this->getprojectname($itemList->itemcategory));
                      }
                
                $from=$this->employeedetails->getMailId($this->session->userdata("user_id"));
                $to=$listmail->to;
                $cc=$listmail->cc;
                $bcc=$this->employeedetails->getMailId(903916);
                $subject='';
                $subject=$listmail->subject.' - '.date('m',strtotime($list->timestamp)).date('y',
                strtotime($list->timestamp))." - ".$list->ecrno." - ".
                $this->getshortcutnameValue($list->descipline).' - '.join(',',$projects);
                $body='';
                $body.='<html><body style="background-color: #F8F8FF; ">';
                 $body.="<pre>".$listmail->body."</pre>";
                
                $body.='</br><table style="width:100%;">
                        <tr style="background-color: #e3e3e3;">
                            <td align="center"><b>Requester</b></td>
                            <td align="center"><b>Department</b></td>
                            <td align="center"><b>Request Date</b></td>
                        </tr>
                        <tr>
                            <td align="center">'.$this->employeedetails->getName($list->createdby).'</td>
                            <td align="center">'.$this->employeedetails->getDept($list->createdby).'</td>
                            <td align="center">'.date('d-m-Y H:i:s',strtotime($list->timestamp)).'</td>
                        </tr>
                        <tr style="background-color: #e3e3e3;">
                            <td align="center"><b>Project</b></td>
                            <td align="center"><b>Category</b></td>
                            <td align="center"><b>Reason for change</b></td>
                        </tr>
                        
                        <tr>
                            <td align="center">'.join(',',$projects).'</td>
                            <td align="center">'.$this->getSelectionValue($list->category).'</td>
                            <td align="center">'.$list->reason.'</td>
                        </tr>
                                </table>';


                
          $t1=1;
          $tab1="";
          $getitemList=$this->getitemlist($requestno,'1'); //to get all records under HOD  from db
          if(!empty($getitemList)){
              
          
          $tab1.="<br /><table border='1' cellpadding='0' cellspacing='0'  style='width:100%;'>
                            <tr  style='background-color: #e3e3e3;'>
                            <td align='center'>SL No</td>
                            <td align='center'>Header</td>
                            <td align='center'>Category</td>
                            <td align='center'>Drg/Doc No</td>
                            <td align='center'>Description</td>
                            <td align='center'>UOM</td>
                            <td align='center'>Rev No</td>
                            <td align='center'>Desc Of Change</td> 
                            <td align='center'>Details</td> 
                            <td align='center'>Stage Of Implementation</td>
                            </tr>";
          foreach($getitemList as $itemList){
              
          $tab1.="<tr>
                                     <td>".$t1."</td>
                                     <td>".$this->getSelectionValue($itemList->header)."</td>
                                     <td>".$this->getSelectionValue($itemList->itemcategory)."</td>
                                     <td>".$itemList->docno."</td>
                                     <td>".$this->utilities->getShortText($itemList->docno)."</td>
                                     <td>".$this->utilities->getUOMText($itemList->docno)."</td>                                     
                                     <td>".$this->getSelectionValue($itemList->revno)."</td>
                                     <td>".$this->getSelectionValue($itemList->changedesc)."</td>
                                     <td>".$itemList->details."</td>
                                     <td>".$this->getSelectionValue($itemList->implementation)."</td>    
                                </tr>";
                                     $t1++;
                } 
          }
          $tab1.="</table>";
          
          $t2=1;$tc1=1;
          $tab2="";
          $getitemList=$this->getitemlist($requestno,'2'); //to get all records under HOD  from db
          if(!empty($getitemList)){
          $tab2.="<br /><table border='1' cellpadding='0' cellspacing='0'  style='width:100%;'>
                            <tr style='background-color: #e3e3e3;'>
                            <td align='center'>SL No</td>
                            <td align='center'>Category</td>
                            <td align='center'>BOM Code<br/>&nbsp;&nbsp;&nbsp;&nbsp;/Code</td>
                            <td align='center'>BOM Desc<br/>&nbsp;&nbsp;&nbsp;&nbsp;/Description</td>
                            <td align='center'>UOM</td>
                            <td align='center'>Rev No<br/>&nbsp;&nbsp;&nbsp;&nbsp;/Qty</td>
                            <td align='center'>Desc Of Change<br/>&nbsp;&nbsp;&nbsp;&nbsp;/Add/Delete</td> 
                            <td align='center'>Details/Location</td>
                            <td align='center'>Stage Of Implementation</td>
                            </tr>";
          
          
          foreach($getitemList as $itemList){
              
            $tab2.="<tr>
                                     <td>".$t2."</td>
                                     <td>".$this->getSelectionValue($itemList->itemcategory)."</td>
                                     <td>".$itemList->docno."</td>
                                     <td>".$this->utilities->getShortText($itemList->docno)."</td>
                                     <td>".$this->utilities->getUOMText($itemList->docno)."</td>                                     
                                     <td>".$this->getSelectionValue($itemList->revno)."</td>
                                     <td>".$this->getSelectionValue($itemList->changedesc)."</td>
                                     <td>".$itemList->details."</td>
                                     <td>".$this->getSelectionValue($itemList->implementation)."</td>    
                                </tr>"; 
            
            $getsubitemList=$this->getsubitemlist($itemList->itemno,'3'); //to get all records under HOD  from db
            foreach($getsubitemList as $subitemList){
                
            $tab2.="<tr style='background-color:#F0F8FF'>
                                     <td></td>
                                     <td>".$tc1."</td>
                                     <td>".$subitemList->docno."</td>
                                     <td>".$this->utilities->getShortText($subitemList->docno)."</td>
                                     <td>".$this->utilities->getUOMText($itemList->docno)."</td>                                     
                                     <td>".$subitemList->revno."</td>
                                     <td>".$this->getSelectionValue($subitemList->changedesc)."</td>
                                     <td>".$subitemList->details."</td>
                                     <td>-</td>    
                                </tr>"; $tc1++;
            
                
                    }
                $t2++;
                }
          }      
          $tab2.="</table>";      
                
                
                $body.=$tab1.$tab2;
                $body.='</table>';
                //$click=" Please click <a href='".base_url()."'>here</a> to give the reply.</br>";
                $body.='<br><br>Regards,<br>';
                $body.='<em>'.$this->employeedetails->getName($this->session->userdata("user_id")).'</em>';
                $body.='</body></html>';
          
                
                $mailArray=array('from'=>$from,'to'=>$to,'cc'=>$cc,'bcc'=>$bcc,'subject'=>$subject,'body'=>$body);
                if(!empty($to)){
                $this->utilities->sendingmail($mailArray);
                }		
                unset($to,$cc,$bcc,$subject,$body);
        
    }
    function ecmsubhisupdatenew($post_array,$lineitemno,$repeatid)
    {
        if(!empty($lineitemno) && !empty($repeatid)){
        $this->db->where('lineitemno',$lineitemno);
        $this->db->where('delete1',2);
        $this->db->where('repeatid',$repeatid);
        $this->db->update('ecr_v2_hsty',$post_array);
        }
        //u
    }
    function gettargetdisplay($requestno,$repeatid,$status)
    {
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `repeatid`='".$repeatid."' and `requestno`='".$requestno."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getnoofcompleteddays($sdate,$edate)
    {
          "SELECT (count(*)-1) as diff FROM `yeasr_master` WHERE `hci` != 1 AND `dt` !=1 AND `dws` !='MOFF' AND 
                `date` BETWEEN '".$sdate."' AND '".$edate."' AND `loc`='MSFA'";
        $qry=$this->db->query("SELECT (count(*)-1) as diff FROM `yeasr_master` WHERE `hci` != 1 AND `dt` !=1 AND `dws` !='MOFF' AND 
                `date` BETWEEN '".$sdate."' AND '".$edate."' AND `loc`='MSFA'");
        foreach($qry->result() as $qry_list){
        return $qry_list->diff;
        }
    }
    function getnoofcompleteddaysfuture($sdate,$edate)
    {
        
        $qry=$this->db->query("SELECT date FROM `yeasr_master` WHERE `hci` != 1 AND `dt` !=1 AND `dws` !='MOFF' AND
                `date` BETWEEN '".$sdate."' AND '".$edate."' AND `loc`='MSFA'" );
        //foreach($qry->result() as $qry_list){
        //return $qry_list->diff;
        //}
        return $qry->result_array();
    }
    function setMasterData($array=array())
    {
        $filename=getcwd().'/application/views/attachments/ECM/USERDOC/'.$array['file_name'];

        $file=$this->load->file($filename,true);
        $filenext=explode("\n",$file);
        for($i=0;$i<count($filenext);$i++)
        {
            if(!empty($filenext[$i])){
                $each_line_array=explode(";",$filenext[$i]);
                $qry="update `ecr_v2_pdcd` set `pmee`='".$each_line_array[1]."',`pmem`='".$each_line_array[2]."',`pmea`='".rtrim($each_line_array[3])."' where `pid`='".$each_line_array[0]."'";
                echo $qry."<br><br>";
                //$this->db->query($qry);
            }
        }
    }
    function getecmreportall($per_page,$page)
    { 
        $cond="";
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='')){
            $cond.=" and `date` between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-")."' and '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-")."'";
        }
        if(($this->input->post('tfromdate')!='') && ($this->input->post('ttodate')!='') && $this->input->post('ecm_typestatus') !=''){
            if($this->input->post('ecm_typestatus')=='1'){
            $cond.=" and `targetdate` between '".$this->utilities->getDateFormat($this->input->post('tfromdate'),"-","-").''."' and '".$this->utilities->getDateFormat($this->input->post('ttodate'),"-","-").''."'";
            }
            elseif($this->input->post('ecm_typestatus')=='2'){
            $cond.=" and `closeddate` between '".$this->utilities->getDateFormat($this->input->post('tfromdate'),"-","-").''."' and '".$this->utilities->getDateFormat($this->input->post('ttodate'),"-","-").''."'";
            }
        }
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno`='".$this->input->post('requestno')."'";
        }
        if($this->input->post('category')!=''){
            $cond.=" and `category`='".$this->input->post('category')."'";
        }
        if($this->input->post('descipline')!=''){
            $cond.=" and `descipline`='".$this->input->post('descipline')."'";
        }
        if($this->input->post('created')!=''){
            $cond.=" and `createdby`='".$this->input->post('created')."'";
        }
        if($this->input->post('dept')!=''){
            $cond.=" and `dept`='".$this->input->post('dept')."'";
        }
        if($this->input->post('created1')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `header` Like '%".$this->input->post('created1')."%' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('implementation')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `implementation` = '".$this->input->post('implementation')."' and  `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('bom_type')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `bomcat` = '".$this->input->post('bom_type')."'  and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('reviewoutcomesub')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewoutcomesub` Like '%".$this->input->post('reviewoutcomesub')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('dept_randd')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `dept_randd` Like '%".$this->input->post('dept_randd')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_status')!=''){
            if($this->input->post('ecm_status')=='415'){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `changedesc` = '".$this->input->post('ecm_status')."' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
                if(!empty($make))
                {
                    $cond.=" and `requestno` in (".join(',',$make).")";
                }
            }elseif($this->input->post('ecm_status')=='1542'){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `comment` = 'END USER REJECT' and `status`='415' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
                if(!empty($make))
                {
                    $cond.=" and `requestno` in (".join(',',$make).")";
                }else{
                    $cond.="and `requestno` =11111";
                }
            }
            else{  $cond.=" and `closeddate` ='0000-00-00'"; }  
        }
        if($this->input->post('project')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `itemcategory` = '".$this->input->post('project')."' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
            
        }
        if($this->input->post('ecm_project_sub')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `revno` = '".$this->input->post('ecm_project_sub')."' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
            
        }
        if($this->input->post('targetdate') =='on'){
            /*if($this->input->post('ecm_status')=='0'){ 
                $main_project=$this->db->query("SELECT ecr_v2_hsty.requestno , datediff( `attachment` , now( ) ) FROM `ecr_v2_hsty` INNER JOIN (SELECT `requestno`,max( `repeatid` ) AS
            maxval FROM `ecr_v2_hsty` WHERE `delete1` = '0' AND `status` = '968' GROUP BY `requestno`)topval ON `ecr_v2_hsty`.requestno = `topval`.requestno AND 
            `ecr_v2_hsty`.repeatid = `topval`.maxval AND `delete1` = '0' AND `status` = '968' AND `attachment` < now( )");
            }
            elseif($this->input->post('ecm_status')=='415'){
                $main_project=$this->db->query("SELECT ecr_v2_hsty.requestno FROM `ecr_v2_hsty` INNER JOIN ( SELECT `requestno` , max( `repeatid` ) AS maxval FROM `ecr_v2_hsty`
                WHERE `delete1` = '0' AND `status` = '968' GROUP BY `requestno`) topval ON `ecr_v2_hsty`.requestno = `topval`.requestno AND `ecr_v2_hsty`.repeatid
                = `topval`.maxval AND `delete1` = '0' AND `status` = '968' AND `attachment` < (SELECT date_format( `date` , '%Y-%m-%d' ) FROM `ecr_v2_hsty`
                WHERE `delete1` = '0' AND `status` = '415' AND `requestno` = `topval`.requestno GROUP BY `requestno` ORDER BY `date` DESC LIMIT 1)");
            }
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }*/
            if($this->input->post('ecm_status')=='1'){
                $cond.=" and `targetdate`< curdate( ) and `targetdate`!='0000-00-00' and `targetdate`!='1970-01-01'";
            }
            elseif($this->input->post('ecm_status')=='415'){
                $cond.=" and `targetdate`<`closeddate`";
            }
        }
        if($this->input->post('ehs')!=''){
            $cond.=" and `ehs`='".$this->input->post('ehs')."'";
        }
        if($this->input->post('ehs_type')!=''){
            $cond.=" and `ehs_type`='".$this->input->post('ehs_type')."'";
        }
        if($cond!=''){ //$norecords=1;
            $condition=" where `requestno`<>0 and `delete1`='0'  and `status`!='1' ".$cond."";  
        }else{ 
            $condition=" where `delete1`='0' and `status`!='1'";
        }
        
       if($page==''){
            $page=0;
        } 
       //echo "select * from `prs_main` $condition  ";
       $query="select * from `ecr_v2_main`   $condition order by `requestno` asc";
       $qry=$this->db->query($query." LIMIT ".$page.",".$per_page);
        return $qry->result();
    }
    function ecmrecord_count()
    {
        $cond="";
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno`='".$this->input->post('requestno')."'";
        }
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='')){
            $cond.=" and `date` between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-")."' and '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-")."'";
        }
        if(($this->input->post('tfromdate')!='') && ($this->input->post('ttodate')!='') && $this->input->post('ecm_typestatus') !=''){
            if($this->input->post('ecm_typestatus')=='1'){
            $cond.=" and `targetdate` between '".$this->utilities->getDateFormat($this->input->post('tfromdate'),"-","-").''."' and '".$this->utilities->getDateFormat($this->input->post('ttodate'),"-","-").''."'";
            }
            elseif($this->input->post('ecm_typestatus')=='2'){
            $cond.=" and `closeddate` between '".$this->utilities->getDateFormat($this->input->post('tfromdate'),"-","-").''."' and '".$this->utilities->getDateFormat($this->input->post('ttodate'),"-","-").''."'";
            }
        }
        if($this->input->post('category')!=''){
            $cond.=" and `category`='".$this->input->post('category')."'";
        }
        if($this->input->post('descipline')!=''){
            $cond.=" and `descipline`='".$this->input->post('descipline')."'";
        }
        if($this->input->post('created')!=''){
            $cond.=" and `createdby`='".$this->input->post('created')."'";
        }
        if($this->input->post('dept')!=''){
            $cond.=" and `dept`='".$this->input->post('dept')."'";
        }
        if($this->input->post('created1')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `header` Like '%".$this->input->post('created1')."%' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('implementation')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `implementation` = '".$this->input->post('implementation')."' and  `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('bom_type')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `bomcat` = '".$this->input->post('bom_type')."'  and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('reviewoutcomesub')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewoutcomesub` Like '%".$this->input->post('reviewoutcomesub')."%'  and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('dept_randd')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `dept_randd` Like '%".$this->input->post('dept_randd')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_status')!=''){
            if($this->input->post('ecm_status')=='415'){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `changedesc` = '".$this->input->post('ecm_status')."' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
                if(!empty($make))
                {
                    $cond.=" and `requestno` in (".join(',',$make).")";
                }
            }elseif($this->input->post('ecm_status')=='1542'){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `comment` = 'END USER REJECT' and `status`='415' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
                if(!empty($make))
                {
                     $cond.=" and `requestno` in (".join(',',$make).")";
                }else{
                    $cond.="and `requestno` =11111";
                }
            }
           else{  $cond.=" and `closeddate` ='0000-00-00'"; } 
        }
        if($this->input->post('project')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `itemcategory` = '".$this->input->post('project')."' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
            
        }
        if($this->input->post('ecm_project_sub')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `revno` = '".$this->input->post('ecm_project_sub')."' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
            
        }
        if($this->input->post('targetdate') =='on'){
            /*if($this->input->post('ecm_status')=='0'){ 
                $main_project=$this->db->query("SELECT ecr_v2_hsty.requestno , datediff( `attachment` , now( ) ) FROM `ecr_v2_hsty` INNER JOIN (SELECT `requestno`,max( `repeatid` ) AS
                maxval FROM `ecr_v2_hsty` WHERE `delete1` = '0' AND `status` = '968' GROUP BY `requestno`)topval ON `ecr_v2_hsty`.requestno = `topval`.requestno AND 
                `ecr_v2_hsty`.repeatid = `topval`.maxval AND `delete1` = '0' AND `status` = '968' AND `attachment` < now( )");
            }
            elseif($this->input->post('ecm_status')=='415'){
                $main_project=$this->db->query("SELECT ecr_v2_hsty.requestno FROM `ecr_v2_hsty` INNER JOIN ( SELECT `requestno` , max( `repeatid` ) AS maxval FROM `ecr_v2_hsty`
                WHERE `delete1` = '0' AND `status` = '968' GROUP BY `requestno`) topval ON `ecr_v2_hsty`.requestno = `topval`.requestno AND `ecr_v2_hsty`.repeatid
                = `topval`.maxval AND `delete1` = '0' AND `status` = '968' AND `attachment` < (SELECT date_format( `date` , '%Y-%m-%d' ) FROM `ecr_v2_hsty`
                WHERE `delete1` = '0' AND `status` = '415' AND `requestno` = `topval`.requestno GROUP BY `requestno` ORDER BY `date` DESC LIMIT 1)");
            }
            
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }*/
            if($this->input->post('ecm_status')=='1'){
                $cond.=" and `targetdate`< curdate( ) and `targetdate`!='0000-00-00' and `targetdate`!='1970-01-01'";
            }
            elseif($this->input->post('ecm_status')=='415'){
                $cond.=" and `targetdate`<`closeddate`";
            }
        }
        if($this->input->post('ehs')!=''){
            $cond.=" and `ehs`='".$this->input->post('ehs')."'";
        }
        if($this->input->post('ehs_type')!=''){
            $cond.=" and `ehs_type`='".$this->input->post('ehs_type')."'";
        }
        if($cond!=''){ //$norecords=1;
            $condition=" where `requestno`<>0 and `delete1`='0' and `status`!='1'".$cond." ";  
        }else{ 
            $condition=" where `delete1`='0' and `status`!='1'";
        }
        if($condition==''){ 
            //return $this->db->count_all($table);
        }else{
            //echo "select count(distinct(`unit_no`)) as numrows from `lom_newrequest` ".$condition." ";
            $query=$this->db->query('select count(*) as numrows from `ecr_v2_main` '.$condition.' order by `requestno` asc' );
            if($query->num_rows()==0)
                return 0;
            $row=$query->row();
            return $row->numrows;
        }
    }
    function getecmall($per_page,$page)
    { 
        $cond="";
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='')){
            $cond.=" and `date` between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'";
        }
        
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno` IN (".$this->input->post('requestno').")";
        }
        if($this->input->post('ecm_typestatus')!=''){
            $ecm_typestatus=$this->input->post('ecm_typestatus');$condmew="";
            if($ecm_typestatus=='2'){
                $condmew.="  `type` ='".$this->input->post('ecm_typestatus')."'";
            }
            elseif($ecm_typestatus=='12'){
                $condmew.="  `header` ='".$this->input->post('ecm_typestatus')."'";
            }
            elseif($ecm_typestatus=='151'){
                $condmew.="  `itemcategory` ='".$this->input->post('ecm_typestatus')."'";
            }
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where ".$condmew." and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('created')!=''){
            /* "SELECT distinct `requestno` FROM `ecr_v2_hsty` where ((`reviewid`='1106' and `status`='681' 
                    and `associate`='".$this->input->post('created')."') OR (`reviewid`='1304' and `status`='710' 
                    and `associate`='".$this->input->post('created')."')) and `delete1`='0'  and `date` 
                    between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'";
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where ((`reviewid`='1106' and `status`='681' 
                    and `associate`='".$this->input->post('created')."') OR (`reviewid`='1304' and `status`='710' 
                    and `associate`='".$this->input->post('created')."')) and `delete1`='0'  and `date` 
                    between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }*/
        }
        
        
        
        if($this->input->post('ecm_type')!=''){
            
            $ecm_type=$this->input->post('ecm_type');
            if($ecm_type=='679'){
                $cond.=" and `status`='".$this->input->post('ecm_type')."' and `lineitemno`='947'";
            }elseif($ecm_type=='681'){
                $cond.=" and `status`='".$this->input->post('ecm_type')."' and `reviewid`='1106' and `lineitemno`=''";
            }elseif($ecm_type=='C681'){
                $cond.=" and `status`='681' and `reviewid`='1106' and `lineitemno`!=''";
            }
            elseif($ecm_type=='710'){
                $cond.=" and `status`='".$this->input->post('ecm_type')."' and `reviewid`='1304' and `lineitemno`=''";
            }elseif($ecm_type=='C710'){
                $cond.=" and `status`='710' and `reviewid`='1304' and `lineitemno`!=''";
            }elseif($ecm_type=='716'){
                $cond.=" and `status`='710' and `reviewid`='1304' and `lineitemno`='716'";
            }elseif($ecm_type=='718'){
                $cond.=" and `lineitemno`='707' and `status`='681'";
            }elseif($ecm_type=='719'){
                $cond.=" and `lineitemno`='707' and `status`='710'";
            }
        }
        if($this->input->post('ecm_status')!=''){
            if($this->input->post('ecm_status')=='415'){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `changedesc` = '".$this->input->post('ecm_status')."' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }else{  
            $cond.=" and `closeddate` ='0000-00-00'"; } 
        }
        
        if($cond!=''){ //$norecords=1;
            $condition=" where `requestno`<>0 and `delete1`='0'".$cond."";  
        }else{ 
            $condition=" where `delete1`='0'";
        }
        
        if($page==''){
            $page=0;
        } 
        $query="select * from `ecr_v2_hsty`   $condition order by `requestno`,`repeatid`,`date` ASC";
        $qry=$this->db->query($query." LIMIT ".$page.",".$per_page);
        return $qry->result();
    }
    
    function ecmallrecord_count()
    {
        $cond="";
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='')){
            $cond.=" and `date` between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'";
        }
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno` IN (".$this->input->post('requestno').")";
        }
        if($this->input->post('ecm_typestatus')!=''){
            $ecm_typestatus=$this->input->post('ecm_typestatus');$condmew="";
            if($ecm_typestatus=='2'){
                $condmew.="  `type` ='".$this->input->post('ecm_typestatus')."'";
            }
            elseif($ecm_typestatus=='12'){
                $condmew.="  `header` ='".$this->input->post('ecm_typestatus')."'";
            }
            elseif($ecm_typestatus=='151'){
                $condmew.="  `itemcategory` ='".$this->input->post('ecm_typestatus')."'";
            }
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where ".$condmew." and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('created')!=''){
           /*$main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where ((`reviewid`='1106' and `status`='681' 
                    and `associate`='".$this->input->post('created')."') OR (`reviewid`='1304' and `status`='710' 
                    and `associate`='".$this->input->post('created')."')) and `delete1`='0'  and `date` 
                    between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }*/            
        }
        if($this->input->post('ecm_type')!=''){
            
            $ecm_type=$this->input->post('ecm_type');
            if($ecm_type=='679'){
                $cond.=" and `status`='".$this->input->post('ecm_type')."' and `lineitemno`='947'";
            }elseif($ecm_type=='681'){
                $cond.=" and `status`='".$this->input->post('ecm_type')."' and `reviewid`='1106' and `lineitemno`=''";
            }elseif($ecm_type=='C681'){
                $cond.=" and `status`='681' and `reviewid`='1106' and `lineitemno`!=''";
            }
            elseif($ecm_type=='710'){
                $cond.=" and `status`='".$this->input->post('ecm_type')."' and `reviewid`='1304' and `lineitemno`=''";
            }elseif($ecm_type=='C710'){
                $cond.=" and `status`='710' and `reviewid`='1304' and `lineitemno`!=''";
            }elseif($ecm_type=='716'){
                $cond.=" and `status`='710' and `reviewid`='1304' and `lineitemno`='716'";
            }elseif($ecm_type=='718'){
                $cond.=" and `lineitemno`='707' and `status`='681'";
            }elseif($ecm_type=='719'){
                $cond.=" and `lineitemno`='707' and `status`='710'";
            }
        }
        if($this->input->post('ecm_status')!=''){
            if($this->input->post('ecm_status')=='415'){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `changedesc` = '".$this->input->post('ecm_status')."' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
                if(!empty($make))
                {
                    $cond.=" and `requestno` in (".join(',',$make).")";
                }
            }
           else{  $cond.=" and `closeddate` ='0000-00-00'"; } 
        }
        
        if($cond!=''){ //$norecords=1;
            $condition=" where `requestno`<>0 and `delete1`='0'".$cond." ";  
        }else{ 
            $condition=" where `delete1`='0'";
        }
        if($condition==''){ 
            //return $this->db->count_all($table);
        }else{ 
            //echo "select count(distinct(`unit_no`)) as numrows from `lom_newrequest` ".$condition." ";
            $query=$this->db->query('select count(*) as numrows from `ecr_v2_hsty` '.$condition.' order by `requestno`,`repeatid`,`date` ASC');
            if($query->num_rows()==0)
                return 0;
            $row=$query->row();
            return $row->numrows;
        }
    }
    
    function getplanningcolor($reviewid,$requestno,$status,$repeatid)
    {
       $query="select * from `ecr_v2_hsty` where  `reviewid`='".$reviewid."'  and `requestno`='".$requestno."' and `status`='".$status."'  and `repeatid`='".$repeatid."' and`delete1`='0'  order by `date` DESC limit 0,1";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function dashboardrepeatbom($requestno,$repeatid){
        $pcycle="";
        for($i=$repeatid;$i>1;$i--){  
            if($i==2){  $pcycle.=($i-1); }else{  $pcycle.=($i-1).",";}
        }
        
        $query="SELECT count( * ) AS CNT FROM `ecr_v2_item` WHERE `planningcycle` = '".$repeatid."' AND `requestno` = '".$requestno."' AND `type` = '3' and 
        `planningcycle`!='' AND `docno` IN (SELECT `docno` FROM `ecr_v2_item` WHERE `planningcycle` IN (".@$pcycle.") AND `requestno` = '".$requestno."' AND `type` = '3' 
                and `planningcycle`!='')";
        $qry=$this->db->query($query);
        foreach($qry->result() as $qrtloop1);
       $cnt2=$qrtloop1->CNT;
       if(@$cnt2>0){
            return 1;
       }else{
            return 0;
       }
    }
    function getdisableplan($requestno,$repeatid)
    {
       $query="select count(*) AS CNT from `ecr_v2_hsty` where  `reviewid`='1106'  and `requestno`='".$requestno."' and `status`='681'  and `repeatid`='".$repeatid."' and `lineitemno`='' and`delete1`='0' ";
       $qry=$this->db->query($query);
       foreach($qry->result() as $qrtloop);
       $cnt1=$qrtloop->CNT;
       $query1="select count(*) AS CNT from `ecr_v2_hsty` where  `reviewid`='1304'  and `requestno`='".$requestno."' and `status`='710'  and `repeatid`='".$repeatid."' and `lineitemno`='' and`delete1`='0'";
       $qry1=$this->db->query($query1);
       foreach($qry1->result() as $qrtloop1);
       $cnt2=$qrtloop1->CNT;
       $query2="select count(*) AS CNT from `ecr_v2_hsty` where  `reviewid`='1106'  and `requestno`='".$requestno."' and `status`='681'  and `repeatid`='".$repeatid."' and `lineitemno`='709' and`delete1`='0'";
       $qry2=$this->db->query($query2);
       foreach($qry2->result() as $qrtloop2);
       $cnt3=$qrtloop2->CNT;
       if($cnt1>0 || $cnt2>0 || $cnt3==1){
          return 1;
       }else{
          return 0; 
       }
    }
    function setMasterDatanew($array=array())
    {
        $filename=getcwd().'/application/views/attachments/ECM/USERDOC/'.$array['file_name'];

        $file=$this->load->file($filename,true);
        $filenext=explode("\n",$file);
        for($i=0;$i<count($filenext);$i++)
        {
            if(!empty($filenext[$i])){
                $each_line_array=explode(";",$filenext[$i]);
                $qry="update `ecr_v2_main` set `date`='".$each_line_array[2]."' where `requestno`='".$each_line_array[0]."'";
                echo $qry."<br><br>";
            }
        }
    }

    function getplanninghistry($requestno)
    {
        $query="select * from `ecr_v2_item` where  `requestno`='".$requestno."' and `planningcycle`=1 ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function emp_randdfactorymailmaster()
    {
       $query=$this->db->query('select `empcode`,`empname`,`mail_id` from `user_master` where `delete1`="0" and `crnt_sts`="1" and `mail_id` !="" and (`loc`="MSDC" OR `loc`="MSFA")  order by `empname` ASC');
        return $query->result();
    }
    function getreviewfwitemlist($reviewid)
    {
       $query="select * from `ecr_v2_revw` where  `reviewid`='".$reviewid."'   and `delete1`='0' order by `reviewid` desc ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function categorymail($subtype,$shortcutname)
    {
       $query=$this->db->query('select `main` from `ecr_v2_mcat` where `delete1`="0" and `subtype`="'.$subtype.'" and
                `company_code`="1000" and `shortcutname`="'.$shortcutname.'" order by `category` ASC');
        foreach($query->result() as $row){
            return $row->main;
        }
    }
    function getecaddesigneractivelist($status,$requestno,$repeatid,$delete1)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."' and `repeatid`='".$repeatid."' and `comment` !='' and `reviewid` !='' and `delete1`='".$delete1."'");
        return $query->result();
    }
    function getlatestecad($requestno,$status,$reviewid,$repeatid,$comment)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `repeatid`='".$repeatid."' and `reviewid`='".$reviewid."' and `requestno`='".$requestno."'  
               and `status` ='".$status."' and `delete1`='0' and `comment`='".$comment."' order by `hid` desc LIMIT 0,1");
       return $query->result();
    }
    function getcolorcode($requestno,$type)
    {
       $query=$this->db->query("select count(*) as CNT from `ecr_v2_item` where  `requestno`='".$requestno."' and `type`='".$type."'  and `delete1`='0' ");
       foreach($query->result() as $row){
            return $row->CNT;
       }
    }
    function ecmattachmentmail($array=array()){
       
        $this->load->library('email');
        $this->email->clear(TRUE);
        $config['mailtype']="html";
        $config['priority']=2;
        $this->load->helper('path');
        if($array['pathno']=='1'){
            $path=getcwd().'/application/views/attachments/ECM/MAILATTACHMENTS';
        }elseif($array['pathno']=='2'){
            $path=getcwd().'/application/views/attachments/ECM/USERDOC';
        }
        $path=set_realpath($path);
        $this->email->initialize($config);        
        
        $this->email->from(@$array['from']);
        $this->email->to(@$array['to']);
        $this->email->cc(@$array['cc']);        
        $this->email->bcc(@$array['bcc']);        
        $this->email->subject(@$array['subject']);
        $this->email->message(@$array['body']);
        if(!empty($array['attach1'])){
            $this->email->attach($path."/".@$array['attach1']);
        }        
        if(!empty($array['attach2'])){
            $this->email->attach($path."/".@$array['attach2']);
        }
        if (!$this->email->send()){
            return 0;
        }else{
            if(!empty($array['attach1']) && $array['pathno']=='1'){ unlink($path.'/'.$array['attach1']); }
            if(!empty($array['attach2']) && $array['pathno']=='1'){ unlink($path.'/'.$array['attach2']); }
            return 1;
        }
    }
    function getstatusecr($requestno,$status,$userstatus)
    {
       $query=$this->db->query("select count(*) as CNT from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `status`='".$status."' 
               and `userstatus`='".$userstatus."' and `delete1`='0' ");
       foreach($query->result() as $row){
            return $row->CNT;
       }
    }
    function getstagesecr($requestno)
    {
       $query=$this->db->query("select count(*) as CNT from `ecr_v2_item` where  `requestno`='".$requestno."' and `type` IN(1,2) 
                and `delete1`='0' and (`implementation`='678' OR `implementation`='83' OR `implementation`='84' OR `implementation`='85')");
       foreach($query->result() as $row){
            return $row->CNT;
       }
    }
    function getreviewcnt($requestno)
    {
       $qry=$this->db->query("select (select count(*) from `ecr_v2_revw` where `requestno`='".$requestno."' and `delete1`='0') as CNT,t.* from `ecr_v2_revw` t 
               where `requestno`='".$requestno."' and `delete1`='0' and (`mailtopro`='0' OR `mailtopro`='5') ORDER BY `reviewid` DESC LIMIT 0,1");
       return $qry->result();
    }
    function getdesigncnt($requestno)
    {
       $qry1=$this->db->query("SELECT `repeatid` FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND t.`status` = '409' and `delete1`='0' 
           ORDER BY t.`requestno`,t.`repeatid` DESC LIMIT 0,1");
       foreach($qry1->result() as $row);
       $repeatid=@$row->repeatid;
       
       $qry2=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND t.`status` = '524' and t.`delete1`='0'
                and t.`repeatid`='".$repeatid."'");
       foreach($qry2->result() as $row);
       $tcnt=@$row->cnt;       
       
       $qry3=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND t.`status` = '524' and t.`delete1`='0'
                and t.`repeatid`='".$repeatid."' and `userstatus` !='' ORDER BY t.`requestno`,t.`repeatid` DESC");
       foreach($qry3->result() as $row);
       $tcnt1=@$row->cnt;
       
       $qry4=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND t.`status` = '524' and t.`delete1`='0'
                and t.`repeatid`='".$repeatid."' and `userstatus` ='' ORDER BY t.`requestno`,t.`repeatid` DESC");
      foreach($qry4->result() as $row);
       $tcnt2=@$row->cnt;
       
       if(empty($repeatid)){
           return 0; 
       }
       elseif($tcnt==$tcnt2){
          return 1; 
       }elseif($tcnt==$tcnt1){
          return 2; 
       }else{
          return 3; 
       }     
    }
    function getplanningcnt($requestno,$type)
    {
       if($type==1){
           $qry=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND (t.`status` = '681' OR t.`status` = '710') and t.`delete1`='0'
                and (t.`reviewid`='1106' OR t.`reviewid`='1304') and t.`lineitemno`=''");
           foreach($qry->result() as $row); 
           return $row->cnt;
       }elseif($type==2){
           $qry1=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND t.`status` = '679' and t.`delete1`='0'
                and t.`comment`='' and t.`lineitemno`='718'");
           foreach($qry1->result() as $row1);  
           return $row1->cnt;
       }
       elseif($type==3){
           $qry2=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND t.`status` = '720' and t.`delete1`='0'
                and t.`comment`='' and t.`lineitemno`='719'");
           foreach($qry2->result() as $row2);  
           return $row2->cnt;
       }elseif($type==4){
           $qry=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND t.`status` = '681' and t.`delete1`='0'
                and t.`reviewid`='1106' and t.`lineitemno`='709'");
           foreach($qry->result() as $row); 
           return $row->cnt;
       }
    }
    function getecadcnt($requestno,$type)
    {
       if($type==1){
           $qry=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_hsty` t WHERE t.`requestno` = '".$requestno."' AND t.`status` = '536' and t.`delete1`='0'
                and t.`reviewid`='1318' and t.`comment`=''");
           foreach($qry->result() as $row); 
           return $row->cnt;
        }
        elseif($type==2){
           $qry1=$this->db->query("SELECT count(*) as cnt FROM `ecr_v2_item` t WHERE t.`requestno` = '".$requestno."' AND t.`type` = '555' and t.`delete1`='0'
                and t.`revno`='545'");
           foreach($qry1->result() as $row1); 
           return $row1->cnt;
        }
    }
    function gethistoryplanningrepeatid($status,$requestno,$repeatid)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status` IN (".$status.") and `repeatid`='".$repeatid."' and `delete1`='0' order by `repeatid`,`date` ASC");
        return $query->result();
    }
    function getivoidetails($lineitemno,$requestno,$status,$delete1,$repeatid)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `repeatid`='".$repeatid."' and `requestno`='".$requestno."'and `delete1` ='".$delete1."' 
               and `lineitemno`='".$lineitemno."' and `status` ='".$status."'  order by `hid` desc LIMIT 0,1");
       return $query->result();
    }
    function getivoidetailscmt($lineitemno,$requestno,$status,$comment,$repeatid)
    {
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `repeatid`='".$repeatid."' and `requestno`='".$requestno."'and `comment` ='".$comment.'|'."' 
               and `lineitemno`='".$lineitemno."' and `status` ='".$status."' and `delete1`='0' order by `hid` desc LIMIT 0,1");
       return $query->result();
    }
    function getlinehistory($requestno)
    {
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and (`status` ='380' OR `status` ='433' OR `status` ='431' OR
           `userstatus`='461' OR `userstatus`='462') and `delete1`='0' and `repeatid`!='' order by `date`,`repeatid` asc ");
        return $query->result();
    }
    
    function getlinelist($itemno,$type)
    {
       $query="select * from `ecr_v2_item` where  `itemno` IN (".$itemno.") and `type`='".$type."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    
    function getbomlinehistory($requestno,$status)
    {
       //echo "select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and (`status` ='433' OR `userstatus`='461') and
       //         `delete1`='0' order by `date` asc "; 
        /*$query=$this->db->query("select h.* from `ecr_v2_hsty` h,`ecr_v2_item` i  where  h.`requestno`='".$requestno."'  and (h.`status` ='433' OR h.`status` ='431'
           OR h.`userstatus`='461' OR h.`userstatus`='462') and h.`delete1`='0' and h.`repeatid`!='' and i.`requestno`=h.`requestno` and i.`itemno`=h.`reviewid`
           and i.`type`='".$type."' order by h.`repeatid`,h.`date` asc ");*/
       $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`  IN(".$status.")  and `delete1`='0' 
               order by `date`,`repeatid` asc ");
       return $query->result();
    }
    
    function endcmtrev($requestno,$lineitemno,$status,$repeatid){
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `lineitemno`='".$lineitemno."' and `repeatid`='".$repeatid."' 
                and `status` ='".$status."' and `delete1`='0' order by `hid` desc LIMIT 0,1");
        return $query->result();
    }
    
    function getenable($subtype,$shortcutname)
    {
        $query=$this->db->query("select `enabled` from `ecr_v2_mcat` where `subtype`='".$subtype."' and `shortcutname`='".$shortcutname."' and `delete1`='0' ");
        foreach($query->result() as $row){
        return $row->enabled; }
    }
    
    function updatefaisequence($requestno,$itemno,$sequence,$delete1){
         
        $query=$this->db->query("select min(`impactattach`) as impactattach from `ecr_v2_revw` WHERE  `requestno`='".$requestno."' and `reviewtype`='".@$itemno."' 
            and  `reqdetails`='".$sequence."' and `delete1`='2' order by `impactattach` ASC limit 0,1 ");
        foreach($query->result() as $row);
        $impactattach=$row->impactattach; 
        //$qry=$this->db->query("update `ecr_v2_revw` set `delete1`='0' WHERE `requestno`='".$requestno."' and `reviewtype`='".@$itemno."' and `reqdetails`='".$sequence."'
        //    and `delete1`='2' and  `impactattach`='".@$impactattach."'");//
        if(!empty($impactattach)){
        $qry=$this->db->query("update `ecr_v2_revw` set `delete1`='0',`horizantal`=(select @update_id:=`horizantal`),`timestamp`=NOW() WHERE `requestno`='".$requestno."' and `reviewtype`='".@$itemno."' and `reqdetails`='".$sequence."'
            and `delete1`='2' and  `impactattach`='".@$impactattach."'");    
        $qry1=$this->db->query('select @update_id as ud');
        foreach($qry1->result() as $rowht){
            return $rowht->ud;
            }
        }
    }
    function getdtsrenable($requestno)
    {
         //echo "select `selection`,`suffix` from `lom_sel_master` where `id`='".$id."'";
        $query=$this->db->query("SELECT * FROM `ecr_v2_revw` WHERE `reviewtype` = '427' AND `requestno` = '".$requestno."' AND `reviewoutcomesub` LIKE '%436%' AND
            `delete1` = '0' ORDER BY `reviewid` DESC LIMIT 0 , 1");
        foreach($query->result() as $row){
        return $row->timestamp; }
        //u
    }
    function getcolorcodeiar($requestno,$itemcategory)
    {
       $query=$this->db->query("select count(*) as CNT from `ecr_v2_item` where  `requestno`='".$requestno."' and `itemcategory`='".$itemcategory."' and `type`='959'
                and `f9` ='' and `header`!='777777' and `delete1`='0' ");
       foreach($query->result() as $row){
            return $row->CNT;
       }
    }
    function getrequestall()
    {
       $query="select * from `ecr_v2_main` where  `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    //report dtsr,euc
    function getecmreportallone($per_page,$page)
    { 
        $cond="";
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno` IN (".$this->input->post('requestno').")";
        }
        $statusfun="";$statusfun1="";
        if($this->input->post('ecm_rtype')=='1'){
            $statusfun=409;$statusfun1=524;
        }elseif($this->input->post('ecm_rtype')=='2'){
            $statusfun=725;$statusfun1=726;
        }elseif($this->input->post('ecm_rtype')=='4'){
            $statusfun=599;$statusfun1=602;
        }elseif($this->input->post('ecm_rtype')=='5'){
            $statusfun1='732,736';
        }elseif($this->input->post('ecm_rtype')=='6'){
            $statusfun1=1516;
        }
        
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='') && ($this->input->post('ecm_rtype') !='3')){
            
            if($this->input->post('ecm_rtype')=='1'||$this->input->post('ecm_rtype')=='2'||$this->input->post('ecm_rtype')=='4'){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` in (".$statusfun.") and `date` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'");
            }else{
                $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where  `date` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'");
            }
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if(($this->input->post('rfromdate')!='') && ($this->input->post('rtodate')!='')){
            $cond.=" and `date` between '".$this->utilities->getDateFormat($this->input->post('rfromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('rtodate'),"-","-").' 23:59:59'."'";
        }
        if($this->input->post('descipline')!=''){
            $cond.=" and `descipline`='".$this->input->post('descipline')."'";
        }
        if($this->input->post('created')!=''){
            $cond.=" and `createdby`='".$this->input->post('created')."'";
        }
        if($this->input->post('dept')!=''){
            $cond.=" and `dept`='".$this->input->post('dept')."'";
        }
        if($this->input->post('dept_randd')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `dept_randd` Like '%".$this->input->post('dept_randd')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('created1')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `header` Like '%".$this->input->post('created1')."%' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_status') !=''){
            if($this->input->post('ecm_status') =='1'){
                $cond.=" and `closeddate` ='0000-00-00'";
            }else{
                 $cond.=" and `closeddate` !='0000-00-00'";
            }
        }
        if ($this->input->post('ecm_rstatus') != '') {

            if ($this->input->post('ecm_rtype') == '4') {

                if ($this->input->post('ecm_rstatus') == '1') {
                    $main_project = $this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` in (" .@$statusfun.")  and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make = array();
                    foreach ($make_array as $main_project_val) {
                        array_push($make, $main_project_val->requestno);
                    }
                    if (!empty($make)) {
                        $cond .= " and `requestno` in (" . join(',', $make) . ")";
                    }
                } else {



                    $main_project = $this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where `status` in (".@$statusfun1.")    and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make = array();
                    foreach ($make_array as $main_project_val) {

                        array_push($make, $main_project_val->requestno);
                    }
                    if (!empty($make)) {
                        $cond .= " and `requestno` in (" . join(',', array_unique($make)) . ")";
                    }
                }
            } else {


                if ($this->input->post('ecm_rstatus') == '1') {
                    $main_project = $this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` in (".@$statusfun1.") and `userstatus`='0' and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make = array();
                    foreach ($make_array as $main_project_val) {
                        array_push($make, $main_project_val->requestno);
                    }
                    if (!empty($make)) {
                        $cond .= " and `requestno` in (" . join(',', $make) . ")";
                    }
                } else {
                    $main_project = $this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` in (".@$statusfun1.") and `userstatus`='0' and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make1 = array();
                    foreach ($make_array as $main_project_val) {
                        array_push($make1, $main_project_val->requestno);
                    }


                    $main_project = $this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where `status` in (".@$statusfun1.") and `userstatus` !=''  and `userstatus`  !='0' and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make = array();
                    foreach ($make_array as $main_project_val) {
                        if (in_array($main_project_val->requestno, $make1) != '1') {
                            array_push($make, $main_project_val->requestno);
                        }
                    }
                    if (!empty($make)) {
                        $cond .= " and `requestno` in (" . join(',', array_unique($make)) . ")";
                    }
                }
            }
        }
        if($this->input->post('created2')!=''){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('created2')."' and `status`=".@$statusfun1."
                     and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('deptrandd')!=''){
            
            $main_project=$this->db->query("select `empcode` from `user_master` where `delete1`=0 and `crnt_sts`=1  and `department`='".$this->input->post('deptrandd')."' ");
            $make_array=$main_project->result();
            $make1=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make1,$main_project_val->empcode);
            }
            if(!empty($make1))
            {
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` in (".join(',',$make1).")  and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
            }
        }
        if($this->input->post('created3')!='' || $this->input->post('ecm_estatus')!=''){
            $userstatus="";
            if($this->input->post('ecm_estatus')!=''){
                $userstatus="and `userstatus`=".$this->input->post('ecm_estatus');
            }
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('created3')."' ".@$userstatus."  
                    and `status`=".@$statusfun1." and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('itemno')!=''){
            //lineitemno
            $main_project=$this->db->query("SELECT distinct i.`requestno` FROM `ecr_v2_item` i,`ecr_v2_hsty` h where i.`docno` Like 
                    '%".$this->input->post('itemno')."%' and h.`lineitemno`=i.`itemno` and (i.`type`='1' or i.`type`='2') and h.`delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='') && ($this->input->post('ecm_rtype') =='3')){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where  `type`='417' and `ivdfdate` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('rcause')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `header` = '".$this->input->post('rcause')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('caction')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `itemcategory` = '".$this->input->post('caction')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('rcausestatus')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `revno` = '".$this->input->post('rcausestatus')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('drcausestatus')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `changedesc` = '".$this->input->post('drcausestatus')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
         if($this->input->post('created4')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `docno` = '".$this->input->post('created4')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('mcode')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `docno` = '".$this->input->post('mcode')."' and `type`='600' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('faiscode')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `faicode` = '".$this->input->post('faiscode')."' and (`type`='1' or `type`='2') and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('created5')!=''){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('created5')."' and `status`=".@$statusfun1."
                     and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('itemnopdf')!=''){
            //lineitemno
            $main_project=$this->db->query("SELECT distinct i.`requestno` FROM `ecr_v2_item` i,`ecr_v2_hsty` h where i.`docno` Like 
                    '%".$this->input->post('itemnopdf')."%' and h.`lineitemno`=i.`itemno` and (i.`type`='1' or i.`type`='2') and h.`delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }if($this->input->post('itemnoivi')!=''){
            //lineitemno
            $main_project=$this->db->query("SELECT distinct i.`requestno` FROM `ecr_v2_item` i,`ecr_v2_hsty` h where i.`docno` Like 
                    '%".$this->input->post('itemnoivi')."%' and h.`lineitemno`=i.`itemno` and (i.`type`='1' or i.`type`='2') and h.`delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('dept_ivi')!=''){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `reviewid` = '".$this->input->post('dept_ivi')."' and 
                    `status` IN (".@$statusfun1.") and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('dept_ivicat')!=''){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `userstatus` = '".$this->input->post('dept_ivicat')."' and 
                    `status` IN (".@$statusfun1.") and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_planstatus')!=''){
            $condfr="";
            if($this->input->post('ecm_planstatus') =='1'){
                $condfr.=" and `userstatus` = '0'";
            }else{
                 $condfr.=" and `userstatus` = '733'";
            }
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where  
                    `status` IN (".@$statusfun1.") and `delete1`='0' ".@$condfr." ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_reqstatus')!=''){
            $condfr="";
            if($this->input->post('ecm_reqstatus') =='1'){
                $condfr.=" and `userstatus` = '0'";
            }else{
                 $condfr.=" and `userstatus` != ''";
            }
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where  
                    `status` IN (".@$statusfun1.") and `delete1`='0' ".@$condfr." ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        
        if($cond!=''){ //$norecords=1;
            $condition=" where `requestno`<>0 and `delete1`='0'  and `status`!='1' ".$cond."";  
        }else{ return;
            //$condition=" where `delete1`='0' and `status`!='1'";
        }
        
       if($page==''){
            $page=0;
        } 
       //echo "select * from `prs_main` $condition  ";
        
       $query="select * from `ecr_v2_main`   $condition order by `requestno` asc";
       $qry=$this->db->query($query." LIMIT ".$page.",".$per_page);
        return $qry->result();
    }
    function ecmrecord_countone()
    {
        $cond="";
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno` IN (".$this->input->post('requestno').")";
        }
        $this->input->post('ecm_rtype');
        $statusfun="";$statusfun1="";
        if($this->input->post('ecm_rtype')=='1'){
            $statusfun=409;$statusfun1=524;
        }elseif($this->input->post('ecm_rtype')=='2'){
            $statusfun=725;$statusfun1=726;
        }elseif($this->input->post('ecm_rtype')=='4'){
            $statusfun=599;$statusfun1=602;
        }
        elseif($this->input->post('ecm_rtype')=='5'){
            $statusfun1='732,736';
        }elseif($this->input->post('ecm_rtype')=='6'){
            $statusfun1=1516;
        }
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='') && ($this->input->post('ecm_rtype') !='3')){
            if($this->input->post('ecm_rtype')=='1'||$this->input->post('ecm_rtype')=='2'||$this->input->post('ecm_rtype')=='4'){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` in (".$statusfun.") and `date` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'");
            }else{
                $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where  `date` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'");
            }
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
            
        }
        if(($this->input->post('rfromdate')!='') && ($this->input->post('rtodate')!='')){
            $cond.=" and `date` between '".$this->utilities->getDateFormat($this->input->post('rfromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('rtodate'),"-","-").' 23:59:59'."'";
        }
        if($this->input->post('descipline')!=''){
            $cond.=" and `descipline`='".$this->input->post('descipline')."'";
        }
        if($this->input->post('created')!=''){
            $cond.=" and `createdby`='".$this->input->post('created')."'";
        }
        if($this->input->post('dept')!=''){
            $cond.=" and `dept`='".$this->input->post('dept')."'";
        }
        if($this->input->post('dept_randd')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `dept_randd` Like '%".$this->input->post('dept_randd')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('created1')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `header` Like '%".$this->input->post('created1')."%' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_status') !=''){
            if($this->input->post('ecm_status') =='1'){
                $cond.=" and `closeddate` ='0000-00-00'";
            }else{
                 $cond.=" and `closeddate` !='0000-00-00'";
            }
        }
        
        if ($this->input->post('ecm_rstatus') != '') {

            if ($this->input->post('ecm_rtype') == '4') {

                if ($this->input->post('ecm_rstatus') == '1') {
                    $main_project = $this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` in (" .@$statusfun.")  and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make = array();
                    foreach ($make_array as $main_project_val) {
                        array_push($make, $main_project_val->requestno);
                    }
                    if (!empty($make)) {
                        $cond .= " and `requestno` in (" . join(',', $make) . ")";
                    }
                } else {



                    $main_project = $this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where `status` in (".@$statusfun1.")    and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make = array();
                    foreach ($make_array as $main_project_val) {

                        array_push($make, $main_project_val->requestno);
                    }
                    if (!empty($make)) {
                        $cond .= " and `requestno` in (" . join(',', array_unique($make)) . ")";
                    }
                }
            } else {


                if ($this->input->post('ecm_rstatus') == '1') {
                    $main_project = $this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` in (".@$statusfun1.") and `userstatus`='0' and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make = array();
                    foreach ($make_array as $main_project_val) {
                        array_push($make, $main_project_val->requestno);
                    }
                    if (!empty($make)) {
                        $cond .= " and `requestno` in (" . join(',', $make) . ")";
                    }
                } else {
                    $main_project = $this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` in (".@$statusfun1.") and `userstatus`='0' and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make1 = array();
                    foreach ($make_array as $main_project_val) {
                        array_push($make1, $main_project_val->requestno);
                    }


                    $main_project = $this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where `status` in (".@$statusfun1.") and `userstatus` !=''  and `userstatus`  !='0' and `delete1`='0'");
                    $make_array = $main_project->result();
                    $make = array();
                    foreach ($make_array as $main_project_val) {
                        if (in_array($main_project_val->requestno, $make1) != '1') {
                            array_push($make, $main_project_val->requestno);
                        }
                    }
                    if (!empty($make)) {
                        $cond .= " and `requestno` in (" . join(',', array_unique($make)) . ")";
                    }
                }
            }
        }
        if($this->input->post('created2')!=''){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('created2')."' and `status`=".@$statusfun1."
                     and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('deptrandd')!=''){
            
            $main_project=$this->db->query("select `empcode` from `user_master` where `delete1`=0 and `crnt_sts`=1  and `department`='".$this->input->post('deptrandd')."' ");
            $make_array=$main_project->result();
            $make1=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make1,$main_project_val->empcode);
            }
            if(!empty($make1))
            {
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` in (".join(',',$make1).")  and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
            }
        }
        if($this->input->post('created3')!='' || $this->input->post('ecm_estatus')!=''){
            $userstatus="";
            if($this->input->post('ecm_estatus')!=''){
                $userstatus="and `userstatus`=".$this->input->post('ecm_estatus');
            }
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('created3')."' ".@$userstatus."  
                    and `status`=".@$statusfun1." and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('itemno')!=''){
            //lineitemno
            $main_project=$this->db->query("SELECT distinct i.`requestno` FROM `ecr_v2_item` i,`ecr_v2_hsty` h where i.`docno` Like 
                    '%".$this->input->post('itemno')."%' and h.`lineitemno`=i.`itemno` and (i.`type`='1' or i.`type`='2') and h.`delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='') && ($this->input->post('ecm_rtype') =='3')){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where  `type`='417' and `ivdfdate` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('rcause')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `header` = '".$this->input->post('rcause')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('caction')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `itemcategory` = '".$this->input->post('caction')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('rcausestatus')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `revno` = '".$this->input->post('rcausestatus')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('drcausestatus')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `changedesc` = '".$this->input->post('drcausestatus')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('created4')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `docno` = '".$this->input->post('created4')."' and `type`='417' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('mcode')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `docno` = '".$this->input->post('mcode')."' and `type`='600' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('faiscode')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `faicode` = '".$this->input->post('faiscode')."' and (`type`='1' or `type`='2') and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('created5')!=''){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('created5')."' and `status`=".@$statusfun1."
                     and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('itemnopdf')!=''){
            //lineitemno
            $main_project=$this->db->query("SELECT distinct i.`requestno` FROM `ecr_v2_item` i,`ecr_v2_hsty` h where i.`docno` Like 
                    '%".$this->input->post('itemnopdf')."%' and h.`lineitemno`=i.`itemno` and (i.`type`='1' or i.`type`='2') and h.`delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('dept_ivi')!=''){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `reviewid` = '".$this->input->post('dept_ivi')."' and 
                    `status` IN (".@$statusfun1.") and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('itemnoivi')!=''){
            //lineitemno
            $main_project=$this->db->query("SELECT distinct i.`requestno` FROM `ecr_v2_item` i,`ecr_v2_hsty` h where i.`docno` Like 
                    '%".$this->input->post('itemnoivi')."%' and h.`lineitemno`=i.`itemno` and (i.`type`='1' or i.`type`='2') and h.`delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('dept_ivicat')!=''){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `userstatus` = '".$this->input->post('dept_ivicat')."' and 
                    `status` IN (".@$statusfun1.") and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_planstatus')!=''){
            $condfr="";
            if($this->input->post('ecm_planstatus') =='1'){
                $condfr.=" and `userstatus` = '0'";
            }else{
                 $condfr.=" and `userstatus` = '733'";
            }
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where   
                    `status` IN (".@$statusfun1.") and `delete1`='0' ".@$condfr." ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_reqstatus')!=''){
            $condfr="";
            if($this->input->post('ecm_reqstatus') =='1'){
                $condfr.=" and `userstatus` = '0'";
            }else{
                 $condfr.=" and `userstatus` != ''";
            }
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where   
                    `status` IN (".@$statusfun1.") and `delete1`='0' ".@$condfr." ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        
        if($cond!=''){ //$norecords=1;
            $condition=" where `requestno`<>0 and `delete1`='0' and `status`!='1'".$cond." ";  
        }else{ return;
            //$condition=" where `delete1`='0' and `status`!='1'";
        }
        if($condition==''){ 
            //return $this->db->count_all($table);
        }else{
            //echo "select count(*) as numrows from `ecr_v2_main` '.$condition.' order by `requestno` asc";
            $query=$this->db->query('select count(*) as numrows from `ecr_v2_main` '.$condition.' order by `requestno` asc' );
            if($query->num_rows()==0)
                return 0;
            $row=$query->row();
            return $row->numrows;
        }
    }
    function getecmreview($per_page,$page)
    { 
        $cond="";
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno` IN (".$this->input->post('requestno').")";
        }
        if(($this->input->post('rfromdate')!='') && ($this->input->post('rtodate')!='')){
            $cond.=" and `date` between '".$this->utilities->getDateFormat($this->input->post('rfromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('rtodate'),"-","-").' 23:59:59'."'";
        }
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='') && ($this->input->post('ecm_rtype') =='1')){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw`  where `timestamp` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0' and (`mailtopro` ='5' OR `mailtopro`
                     ='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('descipline')!=''){
            $cond.=" and `descipline`='".$this->input->post('descipline')."'";
        }
        if($this->input->post('created')!=''){
            $cond.=" and `createdby`='".$this->input->post('created')."'";
        }
        if($this->input->post('dept')!=''){
            $cond.=" and `dept`='".$this->input->post('dept')."'";
        }
        if($this->input->post('dept_randd')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `dept_randd` Like '%".$this->input->post('dept_randd')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('created1')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `header` Like '%".$this->input->post('created1')."%' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_status') !=''){
            if($this->input->post('ecm_status') =='1'){
                $cond.=" and `closeddate` ='0000-00-00'";
            }else{
                 $cond.=" and `closeddate` !='0000-00-00'";
            }
        }
        if($this->input->post('reviewtype')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewtype` = '".$this->input->post('reviewtype')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('exe_reviewtype')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `type` = '".$this->input->post('exe_reviewtype')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('reviewoutcome')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewoutcome` = '".$this->input->post('reviewoutcome')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('horizantal')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `horizantal` = '".$this->input->post('horizantal')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('furtherprocess')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewoutcomesub` = '".$this->input->post('furtherprocess')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('checkpoints')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `checkpoints` IN(".$this->input->post('checkpoints').") and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('data_req')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `ncstatus` = '".$this->input->post('data_req')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('risk_asst')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `cost` IN(".$this->input->post('risk_asst').") and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecad_ass')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status`='536' and `associate` = '".$this->input->post('ecad_ass')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('e_designer')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('e_designer')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('m_designer')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('m_designer')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('mcode')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewoutcomesub` like '%".$this->input->post('mcode')."%' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('c_shift')!='' || $this->input->post('f_action')!=''){ 
            $vr="";
            if($this->input->post('c_shift')!=''){
              $vr.=" and `itemcategory` = '".$this->input->post('c_shift')."' ";  
            }elseif($this->input->post('f_action')!=''){
              $vr.=" and `revno` = '".$this->input->post('f_action')."' ";  
            }
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `type`='555' ".$vr." and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('des_verri')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status`='535' and `reviewid` = '".$this->input->post('des_verri')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('fai_process')!=''){
            $cond.=" and `faiprocess` ='".$this->input->post('fai_process')."'";
        }
        if($this->input->post('fai_type')!=''){ 
            
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `faitype`='".$this->input->post('fai_type')."' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('fai_dept')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `horizantal` = '".$this->input->post('fai_dept')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('created2')!=''){ 
            
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `faipostedby`='".$this->input->post('created2')."' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('fcode')!=''){ 
            
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `faicode` LIKE '%".$this->input->post('fcode')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($cond!=''){ //$norecords=1;
            $condition=" where `requestno`<>0 and `delete1`='0'  and `status`!='1' ".$cond."";  
        }else{ return;
            //$condition=" where `delete1`='0' and `status`!='1'";
        }
        
       if($page==''){
            $page=0;
        } 
       //echo "select * from `prs_main` $condition  ";
        
       $query="select * from `ecr_v2_main`   $condition order by `requestno` asc";
       $qry=$this->db->query($query." LIMIT ".$page.",".$per_page);
        return $qry->result();
    }
    function count_ecmreview()
    {
        $cond="";
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno` IN (".$this->input->post('requestno').")";
        }
        if(($this->input->post('rfromdate')!='') && ($this->input->post('rtodate')!='')){
            $cond.=" and `date` between '".$this->utilities->getDateFormat($this->input->post('rfromdate'),"-","-").' 00:00:01'."' and '".$this->utilities->getDateFormat($this->input->post('rtodate'),"-","-").' 23:59:59'."'";
        }
        if(($this->input->post('fromdate')!='') && ($this->input->post('todate')!='') && ($this->input->post('ecm_rtype') =='1')){
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw`  where `timestamp` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0' and (`mailtopro` ='5' OR `mailtopro`
                     ='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('descipline')!=''){
            $cond.=" and `descipline`='".$this->input->post('descipline')."'";
        }
        if($this->input->post('created')!=''){
            $cond.=" and `createdby`='".$this->input->post('created')."'";
        }
        if($this->input->post('dept')!=''){
            $cond.=" and `dept`='".$this->input->post('dept')."'";
        }
        if($this->input->post('dept_randd')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `dept_randd` Like '%".$this->input->post('dept_randd')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($this->input->post('created1')!=''){
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `header` Like '%".$this->input->post('created1')."%' and `type`='4' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('ecm_status') !=''){
            if($this->input->post('ecm_status') =='1'){
                $cond.=" and `closeddate` ='0000-00-00'";
            }else{
                 $cond.=" and `closeddate` !='0000-00-00'";
            }
        }
        
        if($this->input->post('reviewtype')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewtype` = '".$this->input->post('reviewtype')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('exe_reviewtype')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `type` = '".$this->input->post('exe_reviewtype')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('reviewoutcome')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewoutcome` = '".$this->input->post('reviewoutcome')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('horizantal')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `horizantal` = '".$this->input->post('horizantal')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('furtherprocess')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewoutcomesub` = '".$this->input->post('furtherprocess')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('checkpoints')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `checkpoints` IN(".$this->input->post('checkpoints').") and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }  	
        if($this->input->post('data_req')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `ncstatus` = '".$this->input->post('data_req')."' and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('risk_asst')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `cost` IN(".$this->input->post('risk_asst').") and `delete1`='0'
            and (`mailtopro` ='5' OR `mailtopro`='') and (`reviewtype`='427' OR `reviewtype`='492' OR `reviewtype`='513') order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }  
        if($this->input->post('ecad_ass')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status`='536' and `associate` = '".$this->input->post('ecad_ass')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('e_designer')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('e_designer')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('m_designer')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `associate` = '".$this->input->post('m_designer')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('mcode')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `reviewoutcomesub` like '%".$this->input->post('mcode')."%' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('c_shift')!='' || $this->input->post('f_action')!=''){ 
            $vr="";
            if($this->input->post('c_shift')!=''){
              $vr.=" and `itemcategory` = '".$this->input->post('c_shift')."' ";  
            }elseif($this->input->post('f_action')!=''){
              $vr.=" and `revno` = '".$this->input->post('f_action')."' ";  
            }
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `type`='555' ".$vr." and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('des_verri')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status`='535' and `reviewid` = '".$this->input->post('des_verri')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('fai_process')!=''){
            $cond.=" and `faiprocess` ='".$this->input->post('fai_process')."'";
        }
        if($this->input->post('fai_type')!=''){ 
            
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `faitype`='".$this->input->post('fai_type')."' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('fai_dept')!=''){ 
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_revw` where `horizantal` = '".$this->input->post('fai_dept')."' and `delete1`='0'
             order by `reviewid` desc ");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('created2')!=''){ 
            
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `faipostedby`='".$this->input->post('created2')."' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        if($this->input->post('fcode')!=''){ 
            
            
            $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_item` where `faicode` LIKE '%".$this->input->post('fcode')."%' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                 $cond.=" and `requestno` in (".join(',',$make).")";
            }
        }
        
        if($cond!=''){ //$norecords=1;
            $condition=" where `requestno`<>0 and `delete1`='0' and `status`!='1'".$cond." ";  
        }else{ return;
            //$condition=" where `delete1`='0' and `status`!='1'";
        }
        if($condition==''){  
            //return $this->db->count_all($table);
        }else{
            //echo "select count(*) as numrows from `ecr_v2_main` '.$condition.' order by `requestno` asc";
            $query=$this->db->query('select count(*) as numrows from `ecr_v2_main` '.$condition.' order by `requestno` asc' );
            if($query->num_rows()==0)
                return 0;
            $row=$query->row();
            return $row->numrows;
        }
    }
    
    function getecmiar($per_page,$page)
    { 
        $cond="";$cnd="";
        
        if($this->input->post('iar_action') !=''){
              $cnd.=" and `f8`='".$this->input->post('iar_action')."'";
        }
        if($this->input->post('iar_status') !=''){
              $cnd.=" and `f9`='".$this->input->post('iar_status')."'";  
        }
        
        
        if($this->input->post('fromdate')!='' && $this->input->post('todate')!=''){
            
             $cond.="and `date` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'";
             
            if($this->input->post('iar')!=''){ 
           
                    if($this->input->post('iar')=='1'){
                         $cond.=" and `status`='957' and `reviewid`='1106'";
                    }elseif($this->input->post('iar')=='2'){
                        //$cond.=" and `status`='965' and `userstatus`='967' and `comment` = 'IAR COMPLETED' and `reviewid`='1106'";
                    }elseif($this->input->post('iar')=='4'){
                        $cond.=" and `status`='965' and `userstatus`='' and `comment` = '' and `reviewid`='1106'";
                    }

                    if($this->input->post('iar')=='3'){
                         $cond1="";    
                        $main_project=$this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where  `status`='956' and `userstatus`='958' and `reviewid`='1106' and 
                            `date` between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                                 '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `comment`='IAR' and `delete1`='0'");
                        $make_array=$main_project->result();
                        $make=array();
                        foreach($make_array as $main_project_val)
                        {
                           array_push($make,$main_project_val->requestno);
                        }
                        if(!empty($make))
                        {
                            $cond1.=" and `requestno` in (".join(',',$make).")";
                        }
                        
                        if(!empty($cond1)){
                        $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_item` where  `type`='959' and `header` != '777777' AND `f9` = '' and 
                                `delete1`='0' ".$cond1." ".$cnd." group by `requestno`");
                        $make_array1=$main_project1->result();
                        $make1=array();
                        foreach($make_array1 as $main_project_val1)
                        {
                           array_push($make1,$main_project_val1->requestno);
                        }
                        if(!empty($make1))
                        {
                            $cond.=" and `requestno` in (".join(',',$make1).") and `status`='956' and `userstatus`='958' and `reviewid`='1106' and `comment`='IAR'";
                        }   
                    }
                        //$cond.="and i.`type`='959' and i.`f9`='' and i.`header` !='777777' and i.`delete1`='0'";
                    }
            }
            if($this->input->post('iar')==''){
                $cond.=" and (`status`='956' OR `status`='957') and `reviewid`='1106'";
            }
        }
        if($this->input->post('iar')=='2'){
            
            $cond1="";    
            $main_project=$this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where  `status`='956' and `userstatus`='958' and `reviewid`='1106' and `attachment` 
                between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond1.=" and `requestno` in (".join(',',$make).")";
            }
            if(!empty($cond1)){
            $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_item` where  `type`='959' and `header` ='777777' and `delete1`='0' ".$cond1." ".$cnd." AND
               `requestno` NOT IN (SELECT DISTINCT `requestno` FROM `ecr_v2_item` WHERE `type` = '959' AND `header` != '777777' AND `f9` = '' AND `delete1` = '0')");
            $make_array1=$main_project1->result();
            $make1=array();
            foreach($make_array1 as $main_project_val1)
            {
               array_push($make1,$main_project_val1->requestno);
            }
            if(!empty($make1))
            {
                $cond.=" and ((`requestno` in (".join(',',$make1).") and `status`='956' and `reviewid`='1106') OR (`status`='965' and `userstatus`='967' and `comment` = 'IAR COMPLETED' and `reviewid`='1106'))";
            }    
            }    
                //$cond.="and i.`type`='959' and i.`header` ='777777' and i.`delete1`='0' AND i.`requestno` NOT IN (SELECT DISTINCT `requestno` FROM `ecr_v2_item` WHERE 
                //    `type` = '959' AND `header` != '777777' AND `f9` = '' AND `delete1` = '0')";  
        }
        if($this->input->post('descipline')!='' || $this->input->post('project')!='' || $this->input->post('ecm_project_sub')!=''){
            $cond1="";
            $main_project=$this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where  `delete1`='0'  and `reviewid`='1106'  and ((`status`='965' and `date` between
                         '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."') OR (`status`='956' and `attachment` between
                         '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'))");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond1.=" and `requestno` in (".join(',',$make).")";
            }
            if(!empty($cond1)){
            
            //and i.`itemcategory` = '".$this->input->post('project')."' and i.`type`='4' and i.`delete1`='0'    
            if($this->input->post('project')!=''){
                $prd="";
                if($this->input->post('ecm_project_sub')!=''){
                    $prd.="and `revno` = '".$this->input->post('ecm_project_sub')."'";
                }
            $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_item` where `itemcategory` = '".$this->input->post('project')."' and `type`='4'
                     and `delete1`='0' ".$cond1."  ".$prd." group by  `requestno`");
            $make_array1=$main_project1->result();
            $make1=array();
            foreach($make_array1 as $main_project_val1)
            {
               array_push($make1,$main_project_val1->requestno);
            }
            if(!empty($make1))
            {
                $cond.=" and `requestno` in (".join(',',$make1).")";
            }
            }     
                
                
            $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_main` where `descipline`='".$this->input->post('descipline')."' ".$cond1." ");
            $make_array1=$main_project1->result();
            $make1=array();
            foreach($make_array1 as $main_project_val1)
            {
               array_push($make1,$main_project_val1->requestno);
            }
            if(!empty($make1))
            {
                $cond.=" and `requestno` in (".join(',',$make1).")";
            }else{
                $cond="";
                }
            } 
        }
        if($this->input->post('requestno')!=''){ 
            
            $cond1="";
            $main_project=$this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where  `delete1`='0'  and `reviewid`='1106'  and ((`status`='965' and `date` between
                         '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."') OR (`status`='956' and `attachment` between
                         '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'))");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond1.=" and `requestno` in (".join(',',$make).")";
            }
            if(!empty($cond1)){
            
            $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_main` where `requestno` IN (".$this->input->post('requestno').") ".$cond1." ");
            $make_array1=$main_project1->result();
            $make1=array();
            foreach($make_array1 as $main_project_val1)
            {
               array_push($make1,$main_project_val1->requestno);
            }
            if(!empty($make1))
            {
                $cond.=" and `requestno` in (".join(',',$make1).")";
            }
            }
        }
        
            
        //echo $cond;
        if($cond!=''){ //$norecords=1;
            //$condition="where m.`requestno`=h.`requestno` and m.`requestno`=i.`requestno` and i.`requestno`=h.`requestno` and m.`requestno`<>0 and m.`delete1`='0' 
            //    and m.`status`!='1' ".$cond."";  
           $condition="where `requestno`<>0 and `delete1`='0' ".$cond."";
        }else{ return;
            //$condition=" where `delete1`='0' and `status`!='1'";
        }
        
       if($page==''){
            $page=0;
        } 
       //echo "select * from `prs_main` $condition  ";
        
       $query="select * from `ecr_v2_hsty` $condition  order by `requestno` asc";
       $qry=$this->db->query($query." LIMIT ".$page.",".$per_page);
        return $qry->result();
    }
    function getecmiar_count()
    {
        $cond="";
        
        if($this->input->post('iar_action') !=''){
              $cnd.=" and `f8`='".$this->input->post('iar_action')."'";
        }
        if($this->input->post('iar_status') !=''){
              $cnd.=" and `f9`='".$this->input->post('iar_status')."'";  
        }
        
        
        if($this->input->post('fromdate')!='' && $this->input->post('todate')!=''){
            
             $cond.="and `date` between
                        '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'";
             
            if($this->input->post('iar')!=''){ 
           
                    if($this->input->post('iar')=='1'){
                         $cond.=" and `status`='957' and `reviewid`='1106'";
                    }elseif($this->input->post('iar')=='2'){
                        //$cond.=" and `status`='965' and `userstatus`='967' and `comment` = 'IAR COMPLETED' and `reviewid`='1106'";
                    }elseif($this->input->post('iar')=='4'){
                        $cond.=" and `status`='965' and `userstatus`='' and `comment` = '' and `reviewid`='1106'";
                    }

                    if($this->input->post('iar')=='3'){
                         $cond1="";    
                        $main_project=$this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where  `status`='956' and `userstatus`='958' and `reviewid`='1106' and 
                            `date` between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                                 '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `comment`='IAR' and `delete1`='0'");
                        $make_array=$main_project->result();
                        $make=array();
                        foreach($make_array as $main_project_val)
                        {
                           array_push($make,$main_project_val->requestno);
                        }
                        if(!empty($make))
                        {
                            $cond1.=" and `requestno` in (".join(',',$make).")";
                        }
                        
                        if(!empty($cond1)){
                        $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_item` where  `type`='959' and `header` != '777777' AND `f9` = '' and 
                                `delete1`='0' ".$cond1." ".$cnd." group by `requestno`");
                        $make_array1=$main_project1->result();
                        $make1=array();
                        foreach($make_array1 as $main_project_val1)
                        {
                           array_push($make1,$main_project_val1->requestno);
                        }
                        if(!empty($make1))
                        {
                            $cond.=" and `requestno` in (".join(',',$make1).") and `status`='956' and `userstatus`='958' and `reviewid`='1106' and `comment`='IAR'";
                        }   
                    }
                        //$cond.="and i.`type`='959' and i.`f9`='' and i.`header` !='777777' and i.`delete1`='0'";
                    }
            }
            if($this->input->post('iar')==''){
                $cond.=" and (`status`='956' OR `status`='957') and `reviewid`='1106'";
            }
        }
        if($this->input->post('iar')=='2'){
            
            $cond1="";    
            $main_project=$this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where  `status`='956' and `userstatus`='958' and `reviewid`='1106' and `attachment` 
                between '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond1.=" and `requestno` in (".join(',',$make).")";
            }
            if(!empty($cond1)){
            $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_item` where  `type`='959' and `header` ='777777' and `delete1`='0' ".$cond1." ".$cnd." AND
               `requestno` NOT IN (SELECT DISTINCT `requestno` FROM `ecr_v2_item` WHERE `type` = '959' AND `header` != '777777' AND `f9` = '' AND `delete1` = '0')");
            $make_array1=$main_project1->result();
            $make1=array();
            foreach($make_array1 as $main_project_val1)
            {
               array_push($make1,$main_project_val1->requestno);
            }
            if(!empty($make1))
            {
                $cond.=" and ((`requestno` in (".join(',',$make1).") and `status`='956' and `reviewid`='1106') OR (`status`='965' and `userstatus`='967' and `comment` = 'IAR COMPLETED' and `reviewid`='1106'))";
            }    
            }    
                //$cond.="and i.`type`='959' and i.`header` ='777777' and i.`delete1`='0' AND i.`requestno` NOT IN (SELECT DISTINCT `requestno` FROM `ecr_v2_item` WHERE 
                //    `type` = '959' AND `header` != '777777' AND `f9` = '' AND `delete1` = '0')";  
        }
        if($this->input->post('descipline')!='' || $this->input->post('project')!='' || $this->input->post('ecm_project_sub')!=''){
            $cond1="";
            $main_project=$this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where  `delete1`='0'  and `reviewid`='1106'  and ((`status`='965' and `date` between
                         '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."') OR (`status`='956' and `attachment` between
                         '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'))");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond1.=" and `requestno` in (".join(',',$make).")";
            }
            if(!empty($cond1)){
            
            //and i.`itemcategory` = '".$this->input->post('project')."' and i.`type`='4' and i.`delete1`='0'    
            if($this->input->post('project')!=''){
                $prd="";
                if($this->input->post('ecm_project_sub')!=''){
                    $prd.="and `revno` = '".$this->input->post('ecm_project_sub')."'";
                }
            $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_item` where `itemcategory` = '".$this->input->post('project')."' and `type`='4'
                     and `delete1`='0' ".$cond1."  ".$prd."  group by  `requestno`");
            $make_array1=$main_project1->result();
            $make1=array();
            foreach($make_array1 as $main_project_val1)
            {
               array_push($make1,$main_project_val1->requestno);
            }
            if(!empty($make1))
            {
                $cond.=" and `requestno` in (".join(',',$make1).")";
            }
            }     
                
                
            $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_main` where `descipline`='".$this->input->post('descipline')."' ".$cond1." ");
            $make_array1=$main_project1->result();
            $make1=array();
            foreach($make_array1 as $main_project_val1)
            {
               array_push($make1,$main_project_val1->requestno);
            }
            if(!empty($make1))
            {
                $cond.=" and `requestno` in (".join(',',$make1).")";
            }else{
                $cond="";
                }
            } 
        }
        if($this->input->post('requestno')!=''){ 
            
            $cond1="";
            $main_project=$this->db->query("SELECT `requestno` FROM `ecr_v2_hsty` where  `delete1`='0'  and `reviewid`='1106'  and ((`status`='965' and `date` between
                         '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."') OR (`status`='956' and `attachment` between
                         '".$this->utilities->getDateFormat($this->input->post('fromdate'),"-","-").' 00:00:01'."' and
                     '".$this->utilities->getDateFormat($this->input->post('todate'),"-","-").' 23:59:59'."'))");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
            if(!empty($make))
            {
                $cond1.=" and `requestno` in (".join(',',$make).")";
            }
            if(!empty($cond1)){
            
            $main_project1=$this->db->query("SELECT `requestno` FROM `ecr_v2_main` where `requestno` IN (".$this->input->post('requestno').") ".$cond1." ");
            $make_array1=$main_project1->result();
            $make1=array();
            foreach($make_array1 as $main_project_val1)
            {
               array_push($make1,$main_project_val1->requestno);
            }
            if(!empty($make1))
            {
                $cond.=" and `requestno` in (".join(',',$make1).")";
            }
            }
        }
        
        if($cond!=''){ //$norecords=1;
            //$condition=" where m.`requestno`=h.`requestno` and m.`requestno`=i.`requestno` and i.`requestno`=h.`requestno` and m.`requestno`<>0 and m.`delete1`='0'  and m.`status`!='1'
             //       ".$cond." "; 
            $condition="where `requestno`<>0 and `delete1`='0' ".$cond."";
        }else{ return;
            //$condition=" where `delete1`='0' and `status`!='1'";
        }
        if($condition==''){ 
            //return $this->db->count_all($table);
        }else{
            //echo "select count(*) as numrows from `ecr_v2_main` '.$condition.' order by `requestno` asc";
            $query=$this->db->query('select count(*) as numrows from `ecr_v2_hsty` '.$condition.' order by `requestno` asc' );
            if($query->num_rows()==0)
                return 0;
            $row=$query->row();
            return $row->numrows;
        }
    }
    function categorycount($month,$year,$type,$cond){ 
        $andcond="";
        /*if($cond=='1'){
           $andcond=" and `descipline`='".@$type."'"; 
        }*/
        $descipline=$this->input->post('descipline');
        if($cond=='2'){
           //$andcond=" and `closeddate`='0000-00-00'";
           $desciplinearr=implode(',',$this->input->post('descipline'));
           /*if($this->input->post('descipline') !=''){
                $andcond.=" and `descipline` in (".@$desciplinearr.")";
           }*/
           
           
           //if($this->input->post('dept_randd') !=''){
               $andcond=" and m.`closeddate`='0000-00-00'";
               
               //if($this->input->post('descipline') !=''){
                $andcond.=" and m.`descipline` in (".@$desciplinearr.")";
               //}
                $andcond.=" and r.`dept_randd`='".@$this->input->post('dept_randd')."'";
            //     "select count(*) as CNT from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
            //'".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0'";
                $query=$this->db->query("select DISTINCT (r.`requestno`) from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
            '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0'");
                   //foreach($query->result() as $row){
                        //return $row->CNT;
                   //}
                   return count($query->result());
            //}
          /*$query=$this->db->query("select count(*) as CNT from `ecr_v2_main` where  `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'
                ".$andcond." and `delete1`='0' ");
               foreach($query->result() as $row){
                    return $row->CNT;
               }*/
        }
        elseif($cond=='3'){
           //$andcond.=" and `closeddate`!='0000-00-00'";
           $desciplinearr=implode(',',$this->input->post('descipline'));
           //if($this->input->post('descipline') !=''){
           //     $andcond.=" and `descipline` in (".@$desciplinearr.")";
           //}
           
           //if($this->input->post('dept_randd') !=''){ 
               
               $andcond=" and m.`closeddate`!='0000-00-00'"; 
               
               //if($this->input->post('descipline') !=''){
                        $andcond.=" and m.`descipline` in (".@$desciplinearr.")";
               // }
                
                $andcond.=" and r.`dept_randd`='".@$this->input->post('dept_randd')."'";
                
                $query=$this->db->query("select DISTINCT (r.`requestno`) from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
            '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0'");
                   //foreach($query->result() as $row){
                   //     return $row->CNT;
                   //}
                    return count($query->result());
                //}
            /*
          $query=$this->db->query("select count(*) as CNT from `ecr_v2_main` where  `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'
                ".$andcond." and `delete1`='0' ");
               foreach($query->result() as $row){
                    return $row->CNT;
               }*/
        }
        elseif($cond=='5'){
           //$andcond.=" and `closeddate`!='0000-00-00'";
           /*$main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `comment` = 'END USER REJECT' and `status`='415' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
                if(!empty($make))
                {
                    $andcond.=" and `requestno` in (".join(',',$make).")";
                }
            */
           
           
           $desciplinearr=implode(',',$this->input->post('descipline'));
           //if($this->input->post('descipline') !=''){
           //     $andcond.=" and `descipline` in (".@$desciplinearr.")";
           //}
           
           //if($this->input->post('dept_randd') !=''){ 
               
               $andcond=" and m.`closeddate`!='0000-00-00'"; 
               $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `comment` = 'END USER REJECT' and `status`='415' and `delete1`='0'");
            $make_array=$main_project->result();
            $make=array();
            foreach($make_array as $main_project_val)
            {
               array_push($make,$main_project_val->requestno);
            }
                if(!empty($make))
                {
                    $andcond.=" and m.`requestno` in (".join(',',$make).")";
                }
               //if($this->input->post('descipline') !=''){
                        $andcond.=" and m.`descipline` in (".@$desciplinearr.")";
               // }
                
                $andcond.=" and r.`dept_randd`='".@$this->input->post('dept_randd')."'";
                 "select count(*) as CNT from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
            '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0'";
                $query=$this->db->query("select DISTINCT (r.`requestno`) from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
            '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno`  and r.`reviewtype`='427' and m.`delete1`='0' and (r.`reviewoutcome`='431' OR r.`reviewoutcome`='433')");
                   //foreach($query->result() as $row){
                     //   return $row->CNT;
                   //}
                   return count($query->result());
            //}
            /*
          $query=$this->db->query("select count(*) as CNT from `ecr_v2_main` where  `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'
                ".$andcond." and `delete1`='0' ");
               foreach($query->result() as $row){
                    return $row->CNT;
               }*/
        }
        elseif($cond=='4'){
          
            $desciplinearr=implode(',',$this->input->post('descipline'));
            
          //if($this->input->post('dept_randd') !=''){
              //$andcond=" and m.`descipline`='".@$type."'";  
                $andcond.=" and r.`dept_randd`='".@$this->input->post('dept_randd')."'";
                
                        //if($this->input->post('descipline') !=''){
                            $andcond.=" and m.`descipline` in (".@$desciplinearr.")";
                        //}
                        
                    $condreq="";
                      $main_project=$this->db->query("select distinct m.`requestno` from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
                        '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0'");
                              //"SELECT distinct `requestno` FROM `ecr_v2_main` where `date` between  '".$year."-".$month."-01' and
                               //'".$year."-".$month."-31' ".@$andcond." and `delete1`='0'"
                        $make_array=$main_project->result();
                        $make=array();
                        foreach($make_array as $main_project_val)
                        {
                           array_push($make,$main_project_val->requestno);
                        }
                        if(!empty($make))
                        {
                            $condreq.=" and `requestno` in (".join(',',$make).")";
                            //echo "select count(*) as CNT from `ecr_v2_hsty` where  `status`='1011' and `reviewid` ='".$type."' ".@$condreq." 
                            // and `delete1`='0'";
                                $query=$this->db->query("select distinct(`requestno`) from `ecr_v2_hsty` where  `status`='1011' and `reviewid` ='".$type."' ".@$condreq." 
                                        and `delete1`='0' ");
                               //foreach($query->result() as $row){
                                 //   return $row->CNT;
                               //}
                               return count($query->result());
                        }
            //}
            /*$condreq="";$andcond="";
            
                        if($this->input->post('descipline') !=''){
                            $andcond.=" and `descipline` in (".@$desciplinearr.")";
                        }
                      $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_main` where `date` between  '".$year."-".$month."-01' and
                               '".$year."-".$month."-31' ".@$andcond." and `delete1`='0'");
                              //"SELECT distinct `requestno` FROM `ecr_v2_main` where `date` between  '".$year."-".$month."-01' and
                               //'".$year."-".$month."-31' ".@$andcond." and `delete1`='0'"
                        $make_array=$main_project->result();
                        $make=array();
                        foreach($make_array as $main_project_val)
                        {
                           array_push($make,$main_project_val->requestno);
                        }
                        if(!empty($make))
                        {
                            $condreq.=" and `requestno` in (".join(',',$make).")";
                            //echo "select count(*) as CNT from `ecr_v2_hsty` where  `status`='1011' and `reviewid` ='".$type."' ".@$condreq." 
                            // and `delete1`='0'";
                                $query=$this->db->query("select count(*) as CNT from `ecr_v2_hsty` where  `status`='1011' and `reviewid` ='".$type."' ".@$condreq." 
                                        and `delete1`='0' ");
                               foreach($query->result() as $row){
                                    return $row->CNT;
                               }
                        }*/
        }
        
        elseif($cond=='1'){
          //$andcond=" and `descipline`='".@$type."'";
          
          //if($this->input->post('descipline') !='' && $type==$this->input->post('descipline')){
          //      $andcond=" and `descipline`='".@$descipline."'";
          //}elseif($this->input->post('descipline') !='' && $type !=$this->input->post('descipline')){
          //      $andcond=" and `descipline`='0'";
          // }
           
            //if($this->input->post('dept_randd') !=''){
                $andcond=" and m.`descipline`='".@$type."'";
                
                /*if($this->input->post('descipline') !='' && $type==$this->input->post('descipline')){
                $andcond=" and `descipline`='".@$descipline."'";
          }elseif($this->input->post('descipline') !='' && $type !=$this->input->post('descipline')){
                $andcond=" and `descipline`='0'";
           }*/
                
                $andcond.=" and r.`dept_randd`='".@$this->input->post('dept_randd')."'";
            //    echo "select count(*) as CNT from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
           // '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0'";
                $query=$this->db->query("select  DISTINCT (r.`requestno`) from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
            '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0'");
                
                //foreach($query->result() as $row) 
                 //      { //echo count($row);
                        return count($query->result());
                 //  }
            //}
            /*
          $query=$this->db->query("select count(*) as CNT from `ecr_v2_main` where  `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'
                ".$andcond." and `delete1`='0' ");
               foreach($query->result() as $row){
                    return $row->CNT;
               }*/
            
        }
        elseif($cond=='6'){
          
                
                
                $andcond.=" and r.`ecr_doccat`='".@$type."'";
                
                $andcond.=" and r.`dept_randd`='".@$this->input->post('dept_randd')."'";
                $query=$this->db->query("select  DISTINCT (r.`requestno`) from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
            '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0'");
                
                return count($query->result());
            
        }
        // "select count(*) as CNT from `ecr_v2_main` where  `date` between  '".$year."-".$month."-01' and '".$year."-".$month."-31'
        //         ".$andcond." and `delete1`='0' ";
        /*$query=$this->db->query("select count(*) as CNT from `ecr_v2_main` where  `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'
                ".$andcond." and `delete1`='0' ");
       foreach($query->result() as $row){
            return $row->CNT;
       }*/
    }
    function categorycountkpi($month,$year,$type,$cond,$respective,$respectiveyear){ 
        $andcond="";
        if($cond=='1'){
           $andcond=" and `descipline`='".@$type."' and `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'"; 
        }
        elseif($cond=='2'){
           $andcond=" and `closeddate`='0000-00-00' and `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31' and `descipline`='".@$type."'"; 
        }
        elseif($cond=='3'){
           $andcond=" and `closeddate`!='0000-00-00' and `closeddate`  between '".$respectiveyear."-".$respective."-01' and '".$respectiveyear."-".$respective."-31' and
                    `descipline`='".@$type."'  and `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'";//
        }
        elseif($cond=='4'){
            $andcond=" and `closeddate`!='0000-00-00' and `closeddate`  between '".$year."-".$respective."-01' and '".$year."-".$respective."-31' and 
                    `targetdate`>=`closeddate` and `descipline`='".@$type."'";//
        }
        
        //echo  "<br/><br/><br/><br/><br/>"."select count(*) as CNT from `ecr_v2_main` where  delete1`='0' ".$andcond."  `"."-------<br/>";
        $query=$this->db->query("select count(*) as CNT from `ecr_v2_main` where `requestno`<>0 and  `status`!='1' and `delete1`='0' ".$andcond."  ");
       foreach($query->result() as $row){
            return $row->CNT;
       }
    }
    function top3($type)
    {
       //echo "select * from `ecr_v2_hsty` where `requestno` = '".$requestno."' and `status`='".$status."'  and `associate` IN (".$associate.") and`delete1`='0'"; 
       $query=$this->db->query("SELECT * , datediff( now(), `date` ) AS diff FROM `ecr_v2_main` WHERE `targetdate` <  now() AND 
           `closeddate` = '0000-00-00' and `descipline`='".@$type."'  and `delete1`='0' and `status`='0' ORDER BY diff DESC limit 0,3");
       return $query->result();
    }
    function catprirority($month,$year,$header,$itemcategory,$cond){
        $andcond="";$condreq="";
        if($cond==1){
             $andcond.=" AND `header` in (".@$header.")";
        }
        if($cond==2){
             $andcond.=" AND `header` in (".@$header.") AND `itemcategory`='".@$itemcategory."'";
        }
        if($cond==3){
             $andcond.=" AND (`header` in (".@$header.") OR `itemcategory`=".@$itemcategory.")";
        }
        //"SELECT distinct(`requestno`) as requestno FROM `ecr_v2_item` WHERE `delete1` = '0' AND `delete1` = '0' ".@$andcond." 
         //    and `timestamp` between '".$year."-".$month."-01' and '".$year."-".$month."-31'";
        $query=$this->db->query("SELECT distinct(`requestno`) as requestno FROM `ecr_v2_item` WHERE `delete1` = '0' AND `delete1` = '0' ".@$andcond." 
             and `timestamp` between '".$year."-".$month."-01' and '".$year."-".$month."-31'");
        //foreach($query->result() as $row){ return $row->count; }
        
                $make_array=$query->result();
                $make=array();
                foreach($make_array as $main_project_val)
                {
                   array_push($make,$main_project_val->requestno);
                }
                if(!empty($make))
                {
                $condreq.=" and `requestno` in (".join(',',$make).")";
                }else{
                 $condreq.=" and `requestno` =11111";   
                }   
        //echo $condreq;
        
        $andcond="";
        //$descipline=$this->input->post('descipline');
        $desciplinearr=implode(',',$this->input->post('descipline'));
           if($this->input->post('descipline') !=''){
                $andcond.=" and `descipline` in (".@$desciplinearr.")";
           }
           
           if($this->input->post('dept_randd') !=''){ 
               
               //$andcond=" and m.`closeddate`!='0000-00-00'"; 
               
               if($this->input->post('descipline') !=''){
                        $andcond.=" and m.`descipline`  in (".@$desciplinearr.")";
                }
                if(!empty($make))
                { $condreq="";
                $condreq.=" and m.`requestno` in (".join(',',$make).")";
                }else{ $condreq="";
                $condreq.=" and m.`requestno` =11111";   
                } 
                $andcond.=" and r.`dept_randd`='".@$this->input->post('dept_randd')."'";
                
                $query=$this->db->query("select count(*) as CNT from `ecr_v2_main` m,`ecr_v2_revw` r where  m.`date` between '".$year."-".$month."-01' and
            '".$year."-".$month."-31' ".$andcond." and m.`requestno`=r.`requestno` and r.`reviewoutcome`='434' and r.`reviewtype`='427' and m.`delete1`='0' ".@$condreq." ");
                   foreach($query->result() as $row){
                        return $row->CNT;
                   }
            }
            // "select count(*) as CNT from `ecr_v2_main` where  `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'
            //  and `delete1`='0' ".@$andcond." ".@$condreq."";
          $query=$this->db->query("select count(*) as CNT from `ecr_v2_main` where  `date` between '".$year."-".$month."-01' and '".$year."-".$month."-31'
              and `delete1`='0' ".@$andcond." ".@$condreq."");
               foreach($query->result() as $row){
                    return $row->CNT;
               }   
    }
    function checkclosing($requestno,$status,$associate)
    {
       //echo "select * from `ecr_v2_hsty` where `requestno` = '".$requestno."' and `status`='".$status."'  and `associate` IN (".$associate.") and`delete1`='0'"; 
       $query=$this->db->query("select * from `ecr_v2_hsty` where `requestno` = '".$requestno."' and `status`='".$status."'  and `associate` IN (".$associate.") and`delete1`='0'");
       return $query->result();
    }
    function groupitemiarassociate($requestno,$type,$itemcategory)
    {
       $query=$this->db->query('select * from `ecr_v2_item` where `delete1`="0" and `type`="'.$type.'" and `requestno`="'.$requestno.'" and
                `itemcategory`="'.$itemcategory.'" and `delete1`="0" and `header`!="777777" group  by `header`,`itemcategory` ');
        return $query->result();
        
    }
    function reasonfordelay($requestno,$reviewid,$status,$repeatid,$associate,$comment)
    {
        //echo "select * from `ecr_v2_hsty` where `requestno` = '".$requestno."' and `reviewid` = '".$reviewid."' and `repeatid` = '".$repeatid."' 
        //       and `status`='".$status."'  and `associate` = '".$associate."' and `comment` = '".$comment."' and`delete1`='0'";
       $query=$this->db->query("select * from `ecr_v2_hsty` where `requestno` = '".$requestno."' and `reviewid` = '".$reviewid."' and `repeatid` = '".$repeatid."' 
               and `status`='".$status."'  and `associate` = '".$associate."' and `comment` = '".$comment."' and`delete1`='0'");
        return $query->result();
        
    }function idfreasonfordelay($requestno,$lineitemno,$status,$repeatid,$associate,$comment)
    {
        //echo "select * from `ecr_v2_hsty` where `requestno` = '".$requestno."' and `reviewid` = '".$reviewid."' and `repeatid` = '".$repeatid."' 
        //       and `status`='".$status."'  and `associate` = '".$associate."' and `comment` = '".$comment."' and`delete1`='0'";
       $query=$this->db->query("select * from `ecr_v2_hsty` where `requestno` = '".$requestno."' and `lineitemno` = '".$lineitemno."' and `repeatid` = '".$repeatid."' 
               and `status`='".$status."'  and `associate` = '".$associate."' and `comment` = '".$comment."' and`delete1`='0'");
        return $query->result();
        
    }
    function getitemlistroot($type)
    {
       $query="select * from `ecr_v2_item` where  `type`='".$type."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function ucpautomail(){
        $status="460";
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `userstatus`='464'  and `delete1`='0' ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function dtsrautomail(){
        $status='524';
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`=''  and `delete1`='0' ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function getreviewno($requestno,$reviewtype,$reviewoutcome)
    {
         
       $queryst="select count( * ) AS cnt from `ecr_v2_revw` where  `requestno`='".$requestno."'  and `reviewtype`='".$reviewtype."' and 
               `reviewoutcome` = '".$reviewoutcome."' and `delete1`='0'  order by `reviewid` desc ";
       $query=$this->db->query($queryst);
       foreach($query->result() as $qty);
       return $qty->cnt;
    }
    function getecaddtlist($requestno,$status)
    {  
        $query="select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."'  and `delete1`='0' group by `repeatid`";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function ivoideptedit($requestno,$lineitemno,$status,$repeatid,$delete1)
    {
        //echo "select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."' and `repeatid`='".$repeatid."' and `comment` !='' and `reviewid` !='' and `delete1`='".$delete1."'";
        $query=$this->db->query("select * from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."' and `repeatid`='".$repeatid."' and `userstatus` ='' and `lineitemno`='".$lineitemno."' and `delete1`='".$delete1."'");
        return $query->result();
    }
    function ivoilatestdate($requestno,$status)
    {
        
        $query=$this->db->query("select `date` as date from `ecr_v2_hsty` where  `requestno`='".$requestno."'  and `status`='".$status."' and `userstatus` !='' and 
                `delete1`='0' order by `date` DESC LIMIT 0,1");
        foreach($query->result() as $qty);
        return @$qty->date;
    }
    function setMasterDatadfr($array=array())
    {
        $filename=getcwd().'/application/views/attachments/ECM/USERDOC/'.$array['file_name'];

        $file=$this->load->file($filename,true);
        $filenext=explode("\n",$file);$tabledata="<table border='1' id='borderhide' cellspacing='5' style=' width : 100%;border-spacing: 0px; font-size: 12px;'>
                <tr><td>Code</td><td>Rev No</td><td>Date Of Approval</td><td>Issued To</td></tr>";
        for($i=0;$i<count($filenext);$i++)
        {
            if(!empty($filenext[$i])){
                $each_line_array=explode(";",$filenext[$i]);
                if(!empty($each_line_array[3]) && !empty($each_line_array[5])){ 
                    
                    for($j=0;$j<=@$each_line_array[134];$j++){
                        $rev=$j;
                            if($j<9){
                               $rev="0".$j; 
                            }
                             $query1="select count(*) AS CNT from `drawing_tot_bom_final` where  `drawing_bom_main_code`='".@$each_line_array[3]."'  and 
                                    `drawing_bom_rev`='".$rev."' and `delete1`='0'";
                            $qry1=$this->db->query($query1);
                            foreach($qry1->result() as $qry_rev);
                            if($qry_rev->CNT==0){
                                $qry="INSERT INTO `drawing_tot_bom_final` (`type`,`documentownership`,`drawing_bom_project`,`drawing_bom_main_code`,`drawing_bom_main_desc`,`drawing_bom_rev`,`tvar`,`masterdata`) 
                                VALUES ('".@$each_line_array[0]."','".@$each_line_array[1]."','".@$each_line_array[2]."','".@$each_line_array[3]."','".@$each_line_array[4]."','".@$rev."','2','1');";
                                echo $qry."<br><br>";
                                
                                $qrynew=$this->db->query($qry);
                                $qry_list=$this->db->insert_id();
                                //$qry_list=1;
                                $qrysub="INSERT INTO `drawing_tot_bom_history` (`drawing_bom_id`,`bom_status`,`bom_type`,`timestamp`,`masterdata`) 
                                VALUES ('".@$qry_list."','4','2','".date('Y-m-d',strtotime(str_replace('.','-',@$each_line_array[5+@$j])))."','1');";
                                echo $qrysub."<br><br>";
                                $this->db->query($qrysub);
                                
                                $isstm=array(106=>901640,107=>901980,108=>901267,109=>700790,110=>903298,111=>900469,112=>901076,113=>902621,114=>900301,115=>902991,	
                                116=>700997,117=>901416,118=>903391,119=>903292,120=>902665,121=>904366,122=>903746,123=>903916,124=>902367,125=>900529,126=>700443,	
                                127=>903916,128=>901076,129=>902465,130=>902922,131=>900623);
                                $depis=array();
                                for($g=106;$g<=131;$g++){
                                    
                                    if(@$each_line_array[$g]!=''){
                                        $noofcopys=explode('-',@$each_line_array[$g]);
                     $qrysubiss="INSERT INTO `drawing_tot_bom_history` (`drawing_bom_id`,`noofcopys`,`bom_version`,`bom_type`,`bom_associate`,`timestamp`,`masterdata`) 
                     VALUES ('".@$qry_list."','".trim(@$noofcopys[1])."','".@$rev."','3','".@$isstm[$g]."','".date('Y-m-d',strtotime(str_replace('.','-',@$each_line_array[5+@$j])))."','1');";
                                        echo $qrysubiss."<br><br>";
                     $this->db->query($qrysubiss);
                     
                    $queryna="select dwg_shortcut AS shortcut from `drawing_dcd` where `dwg_empcode`='".@$isstm[$g]."' and `dwg_type`='1' and `delete1`='0'";
                            $qryna=$this->db->query($queryna);
                            foreach($qryna->result() as $qtynali);
                            array_push($depis,$qtynali->shortcut);
                                    }
                                }
                                $tabledata.="<tr><td>".@$each_line_array[3]."</td><td>".$rev."</td><td>".@$each_line_array[5+@$j]."</td><td>".join(',',$depis)."</td></tr>";
                            }
                    }
                    if(!empty($each_line_array[132])){
                        
                        $query1="select count(*) AS CNT from `drawing_tot_bom_final` where  `drawing_bom_main_code`='".@$each_line_array[3]."'  and 
                                    `drawing_bom_rev`='999' and `delete1`='0'";
                            $qry1=$this->db->query($query1);
                            foreach($qry1->result() as $qry_rev);
                            if($qry_rev->CNT==0){
                                
                                $typesupp="";$typesuppvalue="";
                                if(@$each_line_array[133]=="NO" && !empty($each_line_array[133])){ $typesupp="2"; }
                                elseif(@$each_line_array[133] !="NO" && !empty($each_line_array[133])){ $typesupp="1"; $typesuppvalue=@$each_line_array[133]; }
                                
                                $qryob="INSERT INTO `drawing_tot_bom_final` (`type`,`documentownership`,`drawing_bom_project`,`drawing_bom_main_code`,`drawing_bom_main_desc`,
                                   `drawing_bom_rev`,`typesupp`,`doc_no`,`tvar`,`masterdata`) 
   VALUES ('".@$each_line_array[0]."','".@$each_line_array[1]."','".@$each_line_array[2]."','".@$each_line_array[3]."','".@$each_line_array[4]."','999','".@$typesupp."','".@$typesuppvalue."','2','1');";
                                echo $qryob."<br><br>";
                                $qryobnew=$this->db->query($qryob);
                                $qryob_list=$this->db->insert_id();
                                //$qry_list=1;
                                $qryobsub="INSERT INTO `drawing_tot_bom_history` (`drawing_bom_id`,`bom_status`,`bom_type`,`timestamp`,`masterdata`) 
                                VALUES ('".@$qryob_list."','4','2','".date('Y-m-d',strtotime(str_replace('.','-',@$each_line_array[132])))."','1');";
                                echo $qrysub."<br><br>";
                                $this->db->query($qryobsub);
                                
                                $isstm=array(106=>901640,107=>901980,108=>901267,109=>700790,110=>903298,111=>900469,112=>901076,113=>902621,114=>900301,115=>902991,	
                                116=>700997,117=>901416,118=>903391,119=>903292,120=>902665,121=>904366,122=>903746,123=>903916,124=>902367,125=>900529,126=>700443,	
                                127=>903916,128=>901076,129=>902465,130=>902922,131=>900623);
                                $depis=array();
                                for($g=106;$g<=131;$g++){
                                    
                                    if(@$each_line_array[$g]!=''){
                                        $noofcopys=explode('-',@$each_line_array[$g]);
                     $qrysubiss="INSERT INTO `drawing_tot_bom_history` (`drawing_bom_id`,`noofcopys`,`bom_version`,`bom_type`,`bom_associate`,`timestamp`,`masterdata`) 
                     VALUES ('".@$qryob_list."','".trim(@$noofcopys[1])."','999','3','".@$isstm[$g]."','".date('Y-m-d',strtotime(str_replace('.','-',@$each_line_array[132])))."','1');";
                                        echo $qrysubiss."<br><br>";
                     $this->db->query($qrysubiss);
                     
                    $queryna="select dwg_shortcut AS shortcut from `drawing_dcd` where `dwg_empcode`='".@$isstm[$g]."' and `dwg_type`='1' and `delete1`='0'";
                            $qryna=$this->db->query($queryna);
                            foreach($qryna->result() as $qtynali);
                            array_push($depis,$qtynali->shortcut);
                                    }
                                }
                                
                        }$tabledata.="<tr><td>".@$each_line_array[3]."</td><td>OB</td><td>".@$each_line_array[132]."</td><td>".join(',',$depis)."</td></tr>";
                    }
                }
            }
        }$tabledata.="</table>";echo $tabledata;
    }
    function getSingleValue($table,$cond,$column)
    {
        $query=$this->db->query("select `".$column."` from `".$table."` where `delete1`='0'".$cond);
        foreach($query->result() as $row){
            return $row->$column;
        }
    }
    function getecmopen_targt($per_page,$page)
    { 
        $cond="";
        if($this->input->post('requestno')!=''){
            $cond.=" and `requestno` IN (".$this->input->post('requestno').")";
        }
       
        $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` IN (732,736) and `delete1`='0' and `userstatus` = '0'");
          $make_array=$main_project->result();
          $make=array();
          foreach($make_array as $main_project_val){
             array_push($make,$main_project_val->requestno);
          }
          if(!empty($make)){
              $cond.=" and `requestno` in (".join(',',$make).")";
          }    
        $condition=" where `requestno`<>0 and `delete1`='0'  and `status`!='1' ".$cond.""; 

       if($page==''){
            $page=0;
        } 
       
      $query="select * from `ecr_v2_main`   $condition order by `requestno` asc";
      $qry=$this->db->query($query." LIMIT ".$page.",".$per_page);
      return $qry->result();
    }
    function ecmopen_targtcount()
    {
      $cond="";
      if($this->input->post('requestno')!=''){
          $cond.=" and `requestno` IN (".$this->input->post('requestno').")";
      }
      $main_project=$this->db->query("SELECT distinct `requestno` FROM `ecr_v2_hsty` where `status` IN (732,736) and `delete1`='0' and `userstatus` = '0'");
      $make_array=$main_project->result();
      $make=array();
      foreach($make_array as $main_project_val){
        array_push($make,$main_project_val->requestno);
      }
      if(!empty($make)){
        $cond.=" and `requestno` in (".join(',',$make).")";
      }
      $condition=" where `requestno`<>0 and `delete1`='0' and `status`!='1'".$cond." ";  
       
      $query=$this->db->query('select count(*) as numrows from `ecr_v2_main` '.$condition.' order by `requestno` asc' );
      if($query->num_rows()==0)
          return 0;
      $row=$query->row();
      return $row->numrows;
        
    }
    
    function ecmivoilist($status)
    {
        $query="select * from `ecr_v2_hsty` where `status` IN (".$status.") and `userstatus`='' and `reviewid` IN(1104,1102,1103,1105,1107,1108,1109,1114,1570) and `delete1`='0' group by `requestno`,`repeatid` ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    
    function getivoiitemlistall($requestno,$status,$repeatid)
    {
        $query="select * from `ecr_v2_hsty` where  `requestno`='".$requestno."' and `status` IN (".$status.") and `userstatus`='' and `reviewid` IN(1104,1102,1103,1105,1107,1108,1109,1114,1570) and `delete1`='0' and `repeatid`='".$repeatid."' order by `date` ASC";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function getalldeptivoi($status)
    {
        $query="select * from `ecr_v2_hsty` where `status` IN (".$status.") and (`userstatus`='' or type_dup='1') and `reviewid` IN(1104,1102,1103,1105,1107,1108,1109,1114,1570) and `delete1`='0' order by `hid` DESC";  //order by `reviewid`
        $qry=$this->db->query($query);
        return $qry->result();
    }
    
    
    function updateData($table,$data,$condition)
    {
      $this->db->where($condition);
      $result=$this->db->update($table,$data);    
      if($result)
      return true;
      else
      return false;
      
    }
    function getecmopenall_targt()
    { 
      $query="select * from `ecr_v2_main` where `requestno`<>0 and `delete1`='0'  and `status`!='1' order by `requestno` asc";
      $qry=$this->db->query($query);
      return $qry->result();
    }
    function setApprove(){
      $tagact=$this->input->post('tagact');
      for($i=0;$i<count($tagact);$i++)
      {
        if($tagact[$i]!=='')
        {
          $slno=$this->input->post('tagact'.$i);
          $querydata=$this->db->query("SELECT * FROM `ecr_v2_main` WHERE `requestno`='".$slno[$i]."' ");
          $q=$querydata->result();
          
        }
      }
    }
    function getHod_code($requestno){
      $query=$this->db->query('select `hod_code` from `ecr_v2_main` where `requestno` ="'.$requestno.'"');
        return $query->row_array();
    }
}

?>
