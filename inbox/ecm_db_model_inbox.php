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
class ecm_db_model_inbox extends CI_Model
{
    function __construct() 
    {
        parent::__construct();
        $this->load->database();
        $this->load->library('upload');
    }
    function getapproval($empcode)
    {
       $query="select * from `ecr_v2_main` where `hod_code` LIKE '%".$empcode."%' and `hod_aprl_sts` ='1' and `delete1`='0' group by `requestno`,`hod_code`";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function geteditlist($empcode)
    {
        $meeditlst=$this->db->query("select * from `ecr_v2_main` where `hod_aprl_sts`='3' and `createdby` LIKE '%".$empcode."%'");
        return $meeditlst->result();
    }
    function subList($requestno){
      $query=$this->db->query("select * from `ecr_v2_main` where  `requestno`='".$requestno."' and `delete1`='0'");
      return $query->result();
    }
    function getlist($empcode)
    {
        $qry="select `ecr_v2_item`.* from `ecr_v2_item`,`ecr_v2_main` where  `ecr_v2_item`.`header` LIKE '%".$empcode."%' and `ecr_v2_item`.`details` NOT LIKE '%".$empcode."%' and `ecr_v2_item`.`type`='4' and `ecr_v2_item`.`changedesc`='0' and `ecr_v2_item`.`delete1`='0' and `ecr_v2_item`.`requestno`=`ecr_v2_main`.`requestno` and `ecr_v2_main`.`hod_aprl_sts` = '2' group by `ecr_v2_item`.`requestno`,`ecr_v2_item`.`header` ";
        $data = $this->db->query($qry);
        return $data->result();
    }
    function getrequeststatus($status)
    {
       $query="select * from `ecr_v2_main` where  `status`='".$status."' and `delete1`='0' and `createdby`='".$this->session->userdata("user_id")."' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getrequest($requestno)
    {
       $query="select * from `ecr_v2_main` where  `requestno`='".$requestno."' and `delete1`='0' ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getSelectionValue($main)
    {
         //echo "select `selection`,`suffix` from `lom_sel_master` where `id`='".$id."'";
        $query=$this->db->query("select `category` from `ecr_v2_mcat` where `main`='".$main."'");
        foreach($query->result() as $row){
        return $row->category;}
        //u
    }
    function getshortcutnameValue($main)
    {
         //echo "select `selection`,`suffix` from `lom_sel_master` where `id`='".$id."'";
        $query=$this->db->query("select `shortcutname` from `ecr_v2_mcat` where `main`='".$main."'");
        foreach($query->result() as $row){
        return $row->shortcutname;}
        //u
    }
    function getrejectstatus($status,$associate)
    {
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `userstatus`='464' and `associate`='".$associate."' and `delete1`='0'  order by `requestno` ASC ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getlinerejectstatus($status,$associate)
    {
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and (`userstatus`='465' OR `userstatus`='467' OR `userstatus`='469') and `associate`='".$associate."' and `delete1`='0'  order by `requestno` ASC ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getreviewiditemlist($requestno,$reviewid)
    {
       $query="select * from `ecr_v2_revw` where  `requestno`='".$requestno."'   and `reviewid`='".$reviewid."' and `delete1`='0'  order by `reviewid` desc ";
       $qry=$this->db->query($query);
       return $qry->result();
    }
    function getbomstatus($associate)
    {
       $query="select * from `ecr_v2_hsty` h,`ecr_v2_item` i where h.`requestno`=i.`requestno` and h.`lineitemno`=i.`itemno` and h.`status`='475' 
               and h.`comment`='' and h.`userstatus` ='' and i.`bomdesigner`='".$associate."' and h.`delete1`='0' group by i.`requestno` ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function getbomstatusnew($status)
    {
       
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `userstatus`='' and `associate`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid`";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function getproductstatus($status,$associate)
    {
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `lineitemno`='".$associate."' and `delete1`='0'  order by `requestno` ASC ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function getplanningstatus($status,$associate)
    {
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `reviewid`='".$associate."' and `delete1`='0' order by `requestno` ASC ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmdesinerlist($status,$associate)
    {
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`='' and `associate`='".$associate."' and `delete1`='0'  order by `requestno` ASC ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function faidept($associate)
    {
        $query="select * from `ecr_v2_revw` where  `horizantal`='".$associate."'
         and `mmtag`='' and `delete1`='0' group by `requestno`,`horizantal` ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function faimedept()
    {
        $query="select * from `ecr_v2_revw` where   `mmtag` !='' and `delete1`='0' ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function faidesignermedept($mailtopro)
    {
        $query="select * from `ecr_v2_revw` h,`ecr_v2_item` i where h.`requestno`=i.`requestno` and h.`reviewtype`=i.`itemno`  and i.`faidesigner`='".$mailtopro."' and i.`faidesinerfeedback`='' and i.`delete1`='0' group by i.`requestno` ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function faincconfirmation()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
         $query="select * from `ecr_v2_revw` where   `ncactive` ='1'  and `horizantal`='".$associate."' and `ncupdate` ='' and `delete1`='0' group by `requestno`,`horizantal` ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function planningconfirmation()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where `reviewid`='1106' and `status` ='681' and `userstatus`='' and `comment` ='' and `delete1`='0' group by `requestno`,`repeatid` order by `date` ASC";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function materailconfirmation()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where `reviewid`='1304' and `status` ='710' and `userstatus`=''  and `comment` ='' and `delete1`='0' group by `requestno`,`repeatid`";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmenduserlist($status)
    {
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `userstatus`='' and `associate`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid`";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmpdfuserlist($status)
    {
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `userstatus`='' and `associate`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid`";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmivoilist($status)
    {   
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        if($associate==1319 || $associate==1320 || $associate==1321 || $associate==$this->session->userdata("908098")){
            $reviewid="and `reviewid` LIKE '%".$associate."%'";
        }else{
            $reviewid="and `reviewid`='".$associate."'";
        }
        //echo $reviewid;
        $query="select * from `ecr_v2_hsty` where `status` IN (".$status.") and `userstatus`='' ".$reviewid." and `delete1`='0' group by `requestno`,`repeatid`";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function getestimationstatus($associate)
    {
        $query="select * from `ecr_v2_hsty` h,`ecr_v2_item` i where h.`requestno`=i.`requestno` and h.`lineitemno`=i.`itemno` and h.`status`='791' 
               and h.`comment`='' and h.`associate`='".$associate."' and h.`delete1`='0' group by h.`requestno`,h.`repeatid`";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmplanverification()
    {
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_hsty` where  `status`='940' and `userstatus`='' and `associate`='".$associate."' and `delete1`='0'
                  group by `requestno`,`repeatid` ";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmiar()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where `reviewid`='".$associate."' and `status` ='956' and `userstatus`=''  and `delete1`='0' 
                group by `requestno`,`repeatid`";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmiar1()
    {
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_item` where `header`='".$associate."' and `type` ='959' and `f9`=''  and `delete1`='0' 
                group by `header`,`requestno`,`itemcategory`";
        //$query="select * from `ecr_v2_hsty` where `associate`='".$associate."' and `status` ='958' and `userstatus`=''  and `delete1`='0' 
        //        group by `requestno`,`repeatid`";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmiar2()
    {
        $associate=$this->employeedetails->getDeptCode($this->session->userdata("user_id"));
        $query="select * from `ecr_v2_hsty` where `reviewid`='".$associate."' and `status` ='965' and `userstatus`=''  and `delete1`='0' 
                group by `requestno`,`repeatid`";
        $qry=$this->db->query($query);
        return $qry->result();
    }
    function getreqdata($status,$associate)
    {
       $query="select * from `ecr_v2_hsty` where  `status`='".$status."' and `comment`=''  and `associate`='".$associate."' and `delete1`='0'  order by `requestno` ASC ";
       $qry=$this->db->query($query);
        return $qry->result();
    }
    function ecmrcalist()
    {
        $associate=$this->session->userdata("user_id");
        $query="select * from `ecr_v2_item` where `rca_status`='1' and docno='".$associate."' and `delete1`='0'";
        $qry=$this->db->query($query);
        return $qry->result();
    }
}

?>
