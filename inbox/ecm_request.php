<html>
    <head>
                  <script>
            
            
            $(document).ready(function(){ var globalva;var globalplace;
                $('#tdfaicat').hide(); 
                $("#m_date").kendoDatePicker({format: "dd-MM-yyyy"});
                var string="53529020001,53529420001,";
                //var newarr=string.filter(function(n){ return n != undefined});
                //var newarr=string.join('').split('');
                var newarr=string.slice(0,-1);
               //alert(newarr);
                
                $('form').submit(function(e){ //alert(554);
                    $(':disabled').each(function(e){
                        $(this).removeAttr('disabled');
                    });
                    
                });
                $('#form1').on('keyup keypress', function(e){
                  var keycode=e.keycode || e.which;
                  if(keycode==13){
                      e.preventDefault();
                      return false;
                  }
                 });
                //var results;
                //var child=[5,8,4,5,1,3,4,1];
                //results=child.filter(function(itm,i){ return child.lastIndexOf(itm) == i && child.indexOf(itm) !=i;})
                //alert(results);
                  //#tabp-1     
                $("#btnSubmit").click(function(){  
                    var tab;$('.current').css('background-color','');
                    //$(this).parent().addClass("current");
                    //$(this).parent().siblings().removeClass("current");
                    //var tab=$(this).attr("id"); 
                    //$('.current').css('background-color','#0000FF');     
                        
                            var lng=$('.cntrows').length; 
                            var not_cap=0;var is_cap=0; var not_cap_subc=0;var is_cap_subc=0; 
                            var cpa=0; var popup=0;var sdpopup=0; var cblen=0; var minitems=0;
                            
                            for(var i=1;i<=lng;i++){
                            $.ajaxSetup({async:false});     
                                var valu=$("#header"+i).val();
                                var itemcategory=$("#itemcategory"+i).val();
                                
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/4",
                                    //{async:false},
                                    {"changedesc":valu},
                                function(data){ 
                                    if(data.count==0){  not_cap++; }
                                    else if(data.count ==1){  is_cap++; }
                                },"json");
                                
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/12",
                                    //{async:false},
                                    {"changedesc":itemcategory},
                                function(data){ 
                                    if(data.count==0){  not_cap_subc++; }
                                    else if(data.count ==1){  is_cap_subc++; }
                                },"json");
                                
                                $('#tabattach'+i).attr('required',false);
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/6",
                                    //{async:false},
                                    {"changedesc":valu},
                                function(data){ //alert(data.count);
                                    //if(data.count==0){ $('#tabattach'+i).attr('required',false); }
                                    if(data.count ==1){ $('#tabattach'+i).attr('required',true); }
                                },"json");
                                
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/10",
                                    //{async:false},
                                    {"changedesc":itemcategory},
                                function(data){ 
                                    //if(data.count==0){ $('#tabattach'+i).attr('required',false); }
                                    if(data.count ==1){ $('#tabattach'+i).attr('required',true);  }
                                },"json");
                                
                                var valu=$("#header"+i).val();
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/9",
                                    //{async:false},
                                    {"changedesc":valu},
                                function(data){ 
                                    //if(data.count==0){  popup=0; }
                                    if(data.count ==1){  popup=1; }
                                },"json");
                                
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/9",
                                    //{async:false},
                                    {"changedesc":itemcategory},
                                function(data){ 
                                    //if(data.count==0){  popup=0;sdpopup=0;}
                                    if(data.count ==1){ popup=1;}
                                },"json");
                                
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/11",
                                    //{async:false},
                                    {"changedesc":itemcategory},
                                function(data){ 
                                    //if(data.count==0){  popup=0;sdpopup=0;}
                                    if(data.count ==1){ sdpopup=1; }
                                },"json");
                                
                                
                            }
                            var bomlng=$('.cntrows6').length; 
                            var subasst6=$('#subasst6').val();     
                            for(var j=1;j<=subasst6;j++){ 
                                $.ajaxSetup({async:false}); 
                                
                                var bom_changedesc=$("#bom_changedesc"+j).val();
                            if(bom_changedesc !='' && bom_changedesc !=undefined){
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/9",
                                    //{async:false},
                                    {"changedesc":bom_changedesc},
                                function(data){ 
                                    if(data.count==0){ cblen=0; }
                                    else if(data.count ==1){ cblen=1; }
                                },"json");
                                
                                
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/13",
                                    //{async:false},
                                    {"changedesc":bom_changedesc},
                                function(data){ 
                                    if(data.count==0 && $('.remove'+j).length=='0'){ minitems=1; }
                                },"json");
                                
                                $('#bomattach'+j).attr('required',false);
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/14",
                                    //{async:false},
                                    {"changedesc":bom_changedesc},
                                function(data){ 
                                    if(data.count ==1){ $('#bomattach'+j).attr('required',true); }
                                },"json");
                              }
                            }
                            //alert(cblen);
                           //alert(is_cap);alert(not_cap);
                            
                        //alert("OK");
                        $(':required:invalid','#form1').each(function(){
                        tab=$('.tab-content').find(':required:invalid').closest('.tab-content').attr('id');
                        });
                        //alert(tab);
                        //$('#ddtab-1').css('background-color','#0000FF');
                        //$(".current input:dd").removeClass("current");
                        $(".tab-content").not("#"+tab).css("display","none");
                        $("#"+tab).fadeIn();
                        if($('.cntrows').length=='0' && $('.hy_class').length=='0'){
                            $("#val1").html("At least One document is required");
                            return false;
                        }else if($('.cntrowsp').length=='0'){
                            $("#val1").html("Project is required");
                            return false;
                        }
                        else if(minitems =='1'){
                               $("#val1").html("Child line item one row should be mandatory");
                                return false;
                        }
                        else if((is_cap ==lng && lng !=1 && lng>0) || (is_cap_subc ==lng && lng !=1 && lng>0)){ 
                            $("#val1").html("Please check PCB Layout items should't contain more than one item");
                            return false;
                        }
                        else if((not_cap !=lng && is_cap !=lng && lng>0) || (not_cap_subc !=lng && is_cap_subc !=lng && lng>0)){
                            $("#val1").html("Please check PCB Layout items should't contain other item");
                            return false;
                        }
                        else if($("#design_check1").prop("checked") ==false && $("#design_check2").prop("checked") ==false){ 
                            $("#val1").html("Please Select Document Approval Confirmation DESIGNER/ME"); 
                            return false; 
                        }
                        else if($("#ehs1").prop("checked") ==false && $("#ehs2").prop("checked") ==false){ 
                            $("#val1").html("Please Select EHS YES/NO"); 
                            return false; 
                        }
                        else if($("#fyi").val()=='356' && $("#cfyi1").prop("checked") ==false && $("#cfyi2").prop("checked") ==false){ 
                            $("#val1").html("Please Select Required/NOT Required"); 
                            return false; 
                        }
                        //else if(popup =='1' || sdpopup =='1' || cblen =='1'){
                        else if(popup =='1'){
                               var cnt=confirm("If BOM changes are applicable click OK and go to BOM tab otherwise click cancel");
                               if(cnt ==true){ return false;  }
                               else{ $("#form1").attr("action","<?php echo base_url();?>index.php/ecm/requestentry");  }
                        }
                        else if(sdpopup =='1'){
                               var cnt=confirm("Enter relative Software SD details to release Software");
                               if(cnt ==true){ return false;  }
                               else{ $("#form1").attr("action","<?php echo base_url();?>index.php/ecm/requestentry");  }
                        }
                        else if(cblen =='1'){
                               var cnt=confirm("WF entry in Tab 1 mandatory for this ECR");
                               if(cnt ==true){ return false;  }
                               else{ $("#form1").attr("action","<?php echo base_url();?>index.php/ecm/requestentry");  }
                        }
                        //}
                        else{
                            $("#form1").attr("action","<?php echo base_url();?>index.php/ecm/requestentry");
                        }
                   
                   var bomlng=$('#subasst6').val(); var li=1;
                    for(var ji=1;ji<=bomlng;ji++){ 
                        if(!document.getElementsByClassName('cl_val'+ji).length<=0){ 
                           $(".cl_val"+ji).each(function(){  
                           $(this).val(li);  
                           });
                           li++; 
                       }else{ }
                    }
                   
                });
                
                $('input.design_check').on('change',function(){ 
                    $('input.design_check').not(this).prop('checked',false);
                });
                
                $("#category").change(function(){
                                $('#ref_no').attr('required',false);
                                $('#m_date').attr('required',false);
                                $('#applicable').attr('required',false);
                                $('#applicable_attach').attr('required',false);
                                
                                $.ajaxSetup({async:false}); 
                                var valu=$("#category").val();
                                
                                $('.ref_dr').hide();
                                $('.ref_no').hide();
                                $('.ref_atr').hide();
                                //$('#ehsyes').hide();
                                
                                if(valu=='1'){
                                    $('.ref_dr').show(); $('#applicable').attr('required',true);  
                                }
                                else{
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/5",
                                    //{async:false},
                                    {"changedesc":valu},
                                    function(data){ //alert(data.count);
                                        //if(data.count==0){  $('.ref_no').hide(); }
                                        //else 
                                        if(data.count ==1){  $('.ref_no').show(); $('#ref_no').attr('required',true);$('#m_date').attr('required',true);  }
                                    },"json");
                                }    
                });
                $("#applicable").change(function(){
                
                                $('#applicable_attach').attr('required',false);
                                //$('#applicable_attach').hide();
                                $('.ref_atr').hide();
                                
                                var valu=$("#applicable").val();//alert(valu);
                                if(valu=='750'){ //alert(valu);
                                    //$('#applicable_attach').show();
                                    $('.ref_atr').show();
                                    $('#applicable_attach').attr('required',true); 
                                }
                });
                $("#field_compatibility").change(function(){
                
                                $('#field_compatibility_remarks').attr('required',false);
                                $('.field_compatibility_remarks').hide();
                                var valu=$("#field_compatibility").val();//alert(valu);
                                if(valu=='77'){ //alert(valu);
                                    $('.field_compatibility_remarks').show();
                                    $('#field_compatibility_remarks').attr('required',true);  
                                }
                });
                $("#cost_estimation").change(function(){
                                $('#cost_estimation_field').attr('required',false);
                                $('.dcice').hide();
                                var valu=$("#cost_estimation").val();
                                $('#cost_estimation_field').val('');//alert(valu);
                                if(valu !='77'){ //alert(valu);
                                    $('.dcice').show();
                                    $('#cost_estimation_field').attr('required',true);  
                                }
                });
                
                
                
                $("#fyi").change(function(){ $.ajaxSetup({async:false}); 
                                $('#justification').val("");
                                $('#tdjustification').hide();
                                $('.fyi1').hide();
                                $('.fyi2').hide();
                                $("#cfyi1").attr('checked',false);
                                $("#cfyi2").attr('checked',false);
                                $("#justification").attr('required',false);
                                $('#tdfaicat').hide();
                                $('#faicat').val('');
                                $('#faicat').attr('required',false);
                                //$('#ref_no').attr('required',false);
                                var valu=$("#fyi").val();
                                $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/8",
                                    //{async:false},
                                    {"changedesc":valu},
                                function(data){ //alert(data.count);
                                    if(data.count==0 && valu !='' && valu!=1575){  $('.fyi1').hide();  $('.fyi2').show(); }
                                    else if(data.count ==1 && valu !='' && valu!=1575){  $('.fyi1').show(); $('.fyi2').hide();   }
                                },"json");
                
                });
                //<?php echo base_url();?>index.php/ecm/requestentry
                $("#btndraft").click(function(){ 
                    
                    $(':required').each(function(e){
                        $(this).removeAttr('required');
                    });
                    
                    $('#category').attr('required',true);
                    $('#ecr_type').attr('required',true);
                    $('#reason').attr('required',true); //alert(5);
                    
                    $("#form1").attr("action","<?php echo base_url();?>index.php/ecm/requestentry/1");
                    
                    var bomlng=$('#subasst6').val(); var li=1;
                    for(var ji=1;ji<=bomlng;ji++){ 
                        if(!document.getElementsByClassName('cl_val'+ji).length<=0){ 
                           $(".cl_val"+ji).each(function(){  
                           $(this).val(li);  
                           });
                           li++; 
                       }else{ }
                    }
                    
                });
                
                //addRowp1();
                //$(".tabp1").attr('checked',true); 
                
                $(document).on('click','.hy_class',function(){ //alert(this.id);
                    $('.bom_sub').show();
               var subitemcount=$("#subitemcount"+this.id).val();
               //alert(this.id);
                if(subitemcount==''){
                    subitemcount=0;
                }
                var k=parseInt(subitemcount)+1;
               
                    $('<tr id="currAsstt6'+this.id+k+'" class="remove'+this.id+'" style="" ></td><td>-</td><td>\n\
&nbsp;&nbsp;&nbsp;&nbsp;<input  style="width :90px;" type="text" name="d_docno[]" id="d_docno'+this.id+k+'" required  \n\
maxlength=""  onKeyPress="return isNumerickey(event)" onclick="exldatanew('+this.id+k+')"  onblur="getdescnew('+this.id+k+','+this.id+');" >\n\
<!--<input  style="width :90px;" type="hidden" name="d_docno_main[]" id="d_docno_main'+this.id+'" />-->\n\
<input type="hidden" id="subitem'+this.id+'" name="subitem[]" value="'+this.id+'" class="cl_val'+this.id+'"/> </td>\n\
<td>-</td><td><span class=""    style="font-size: 15px;  cursor: pointer; " id="'+k+'"  >\n\
<img src="<?php echo base_url(); ?>/public/images/search5.png" width="30" height="30" onclick="desc_popup_new('+this.id+k+');"/></span>\n\
<!--<input type="button"  id="openmat'+k+'"  onclick="desc_popup_new('+this.id+k+');" value=".." class="form-submit-ajax">--></td>\n\
<td><input style="width :100px;" type="text" name="d_docname[]" id="d_docname'+this.id+k+'" required="" readonly \n\
autocomplete="off"></td>\n\
<td><input style="width :50px;" type="text" name="d_docuom[]" id="d_docuom'+this.id+k+'" readonly></td>\n\
<td><input style="width :50px;" type="text" name="bom_qty[]" id="bom_qty'+k+'" required="" \n\
autocomplete="off" onKeyPress="return isNumerickey(event)"></td>\n\
<td><select style="width :100px;" name="bom_category[]" id="bom_category'+k+'" required="" \n\
>'+category18+'</select></td>\n\
<td><textarea style="width :100px;" name="bom_loc[]" id="bom_loc'+k+'" required="" \n\
></textarea></td>\n\
<td>-</td><td><span id="unitremove'+k+'" onclick="removeSubRowtt6('+this.id+k+')" \n\
style=" font-size: 12px; color: red; float:right;"><img src="<?php echo base_url(); ?>/public/images/onebit_33.png" \n\
class="cursor_pointer"  width="15" height="15"/></span></td></tr>').insertAfter($(this).closest('tr'));
            $("#subitemcount"+this.id).val(k);     
            });
                
                //$('.current').css('background-color','#0000FF');
                
               $(".tabs-menu input:checkbox").click(function(event){ 
                    $('.current').css('background-color',''); 
                    //event.preventDefault(); 
                    $(this).parent().addClass("current");
                    $(this).parent().siblings().removeClass("current");
                    var tab=$(this).attr("id"); 
                    //$('.current').css('background-color','#0000FF'); 
                    $(".tab-content").not(tab).css("display","none");
                    $(tab).fadeIn();
                    
                    //alert(tab);   
                    if(tab=="#tab-1"){
                            $('#addSubAss').show();
                            $(".tab1").attr('disabled',true);
                            setTimeout(function(){
                            settablecolumnst1()    
                            },300);
                        }
                    else if(tab=="#tab-6"){ 
                        $('#addSubAss6').show();
                        $(".tab6").attr('disabled',true);
                        setTimeout(function(){
                        settablecolumnst6() ;
                        //$(".hy_class").click();
                        },300);
                        
                        
                        }
                    else if(tab=="#tabp-1"){ 
                        $('#addSubAssp').show();
                        $(".tabp1").attr('disabled',true);
                        addRowp1();
                        }
                    else if(tab=="#taba-1"){ 
                        $('#addSubAssa').show();
                        $(".taba1").attr('disabled',true);
                        }
                    else if(tab=="#tabr-1"){ 
                        $('#addSubAssr').show();
                        $(".tabr1").attr('disabled',true);
                        }    
                });
                
                $('#attach').change(function(){ 
                        $('#name_file_one').html($('#attach').val());
                });
                $(".tabs-menu label").click(function(event){ //alert($(this).parent());
                    $('.current').css('background-color','');  
                    //event.preventDefault(); 
                    $(this).parent().addClass("current");
                    $(this).parent().siblings().removeClass("current");
                    var tab=$(this).attr("id"); 
                    //$('.current').css('background-color','#0000FF'); 
                    $(".tab-content").not(tab).css("display","none");
                    $(tab).fadeIn();
                });
                $("#btnreset").click(function(){
                    window.location='index';
                });
                $("#ref_to").change(function(){ //$('#popupselection').show();
                    $("#ass_empcode").val($("#ref_to").val());
                    var adddes=$("#adddes").val();
                    var designer=$("#ref_to").val();
                    if(adddes==''){
                        adddes=0;
                    }var name="";
                    $.ajax({ 
                        type:'POST',
                        async:false,
                        url:'<?php echo base_url(); ?>index.php/qcc/masterDetails/'+designer,
                        success:function result(data){ 
                                    name=data;
                            }
                        });//alert(name);
                    var addsubunit=parseInt(adddes)+1;
                    $("#popupselection").append('<tr id="currdis'+addsubunit+'">\n\
                    <td><input type="hidden"  name="designer_new[]" id="designer_new'+addsubunit+'" value='+designer+'></td>\n\
                    <td>'+name+'</td><td><span id="unitremove'+addsubunit+'" onclick="removedesigner('+addsubunit+')" style=" font-size: 12px; color: red; float:right;"><img src="<?php echo base_url(); ?>/public/images/onebit_33.png" class="cursor_pointer" width="15" height="15"/></span></td></tr>');
                    $("#adddes").val(addsubunit);
                }); 
               $('#cfyi2').change(function(){ 
                   $("#cfyi1").attr('checked',false);
                   $('#faicat').attr('required',false);
                   if($("#cfyi2").prop("checked") ==true){ 
                        $('#tdjustification').show();
                        $('#tdfaicat').hide();
                        $("#justification").attr('required',true);
                   }
               });
               $('#cfyi1').change(function(){
                   $("#cfyi2").attr('checked',false);
                   $('#faicat').attr('required',true);
                   $("#justification").attr('required',false);
                   $('#faicat').val('');
                   
                   if($("#cfyi1").prop("checked") ==true){ 
                        $('#tdjustification').hide();
                        $('#tdfaicat').show();
                   }
               });
               $('#ehs1').change(function(){ 
                   $("#ehs2").attr('checked',false);
                  //$('#faicat').attr('required',false);
               });
               $('#ehs2').change(function(){ 
                   $("#ehs1").attr('checked',false);
                  //$('#faicat').attr('required',false);
               });
               /*$("#form1").validate({
                    ignore: "",
                    invalidHandler: function(e, validator){  alert(55);
                        //if(validator.errorList.length){
                        //    alert(5);
                        //}
                    }
                }); */
                 
            }); /* end of script*/
            
                    var emps="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/masteruser/',
                    type:'GET',
                    success:function result(data){    emps=data;   }
                           });
                    
                     var projects="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listprojects/',
                    type:'GET',
                    success:function result(data){    projects=data;   }
                           });
                           
                    var locs="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/locmaster/',
                    type:'GET',
                    success:function result(data){    locs=data;   }
                           });
                           
                    var category2="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+2,
                    type:'GET',
                    success:function result(data){    category2=data;   }
                           });
                         
                   
                    var category4="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+4,
                    type:'GET',
                    success:function result(data){    category4=data;   }
                           });   
                    var category5="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+5,
                    type:'GET',
                    success:function result(data){    category5=data;   }
                           });   
                    var category8="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+8,
                    type:'GET',
                    success:function result(data){    category8=data;   }
                           });
                    var category9="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+9,
                    type:'GET',
                    success:function result(data){    category9=data;   }
                           });
                    var category11="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+11,
                    type:'GET',
                    success:function result(data){    category11=data;   }
                           });
                    var category18="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+18,
                    type:'GET',
                    success:function result(data){    category18=data;   }
                           });
                         
            function desc_popup(k){ 
                window.open("<?php echo base_url(); ?>index.php/ecm/materialdesc/valu/docno"+k+"/1","name","width=650,height=350,scrollbars=1",target='_blanck');
            }
            function desc_bompopup(k){
                window.open("<?php echo base_url(); ?>index.php/ecm/materialdesc/valu/bom_docno"+k+"/1","name","width=650,height=350,scrollbars=1");
            }
            function desc_popup_new(k){
                window.open("<?php echo base_url(); ?>index.php/ecm/materialdesc/valu/d_docno"+k+"/2","name","width=650,height=350,scrollbars=1");
            }
            //bom_docno
            function getdesc(vc){  $.ajaxSetup({async:false});
                        var valu=$("#docno"+vc).val();    
                        $.post("<?php echo base_url(); ?>index.php/ecm/getMatDescUOM",
                            {"mcode":valu,"table":'ecr_v2_docs'},
                        function(data){ 
                            if(data.desc=="error" && valu !=''){ 
                                alert("Material Description Not Exits");
                                $("#doc_name"+vc).val("");
                                $("#docno"+vc).val(""); 
                                $("#doc_uom"+vc).val("");
                                $("#doc_ct"+vc).val("");
                            }
                            else if(data.resp !='ME-A' && data.resp !='ME-E' && data.resp !='ME-M' && data.resp !='Training'){
                                alert("ECR not required to modify this document");
                                $("#doc_name"+vc).val("");
                                $("#docno"+vc).val(""); 
                                $("#doc_uom"+vc).val("");
                                $("#doc_ct"+vc).val("");
                            }
                            else if(data.desc !="error"){
                                $("#doc_name"+vc).val(data.desc);
                                $("#doc_uom"+vc).val(data.uom);
                                $("#doc_ct"+vc).val(data.resp);
                                $("#revno"+vc+" option:selected").text(data.revno);
                            }
                        },"json");
                        
            }
            function exldata(vc,place){ 
                globalva=vc; //alert(globalva);
                globalplace=place;
                if(globalplace==1){ var place1="docno"; }
                else if(globalplace==2){ var place1="bom_docno"; }
                document.getElementById(place1+vc).addEventListener('paste',handlePaste);
            }
            function exldatanew(vc){ globalva=0;
                globalva=vc;
                document.getElementById('d_docno'+vc).addEventListener('paste',handlePastenew);
            }
            function getbomdesc(vc){  $.ajaxSetup({async:false});
                        var valu=$("#bom_docno"+vc).val();    
                        $.post("<?php echo base_url(); ?>index.php/ecm/getMatDescUOM",
                            {"mcode":valu,"table":'ecr_v2_docs'},
                        function(data){ 
                            if(data.desc=="error" && valu !=''){ 
                                alert("Material Description Not Exits");
                                $("#bom_docno"+vc).val("");
                                $("#bom_docname"+vc).val("");
                                $("#bom_docuom"+vc).val("");
                                $("#bom_doc_ct"+vc).val("");
                            }
                            else if(data.resp !='ME-A' && data.resp !='ME-E' && data.resp !='ME-M' && data.resp !='Training'){
                                alert("ECR not required to modify this document");
                                $("#bom_docno"+vc).val("");
                                $("#bom_docname"+vc).val("");
                                $("#bom_docuom"+vc).val("");
                                $("#bom_doc_ct"+vc).val("");
                            }
                            else if(data.desc !="error"){ 
                                $("#bom_docname"+vc).val(data.desc);
                                $("#bom_docuom"+vc).val(data.uom);
                                $("#bom_doc_ct"+vc).val(data.resp);
                                $("#bom_revno"+vc+" option:selected").text(data.revno);
                            }
                        },"json");
            }
            var results;
            var childnew =[];
            function getrefactive(valc){ $.ajaxSetup({async:false}); 
                        var valu=$("#changedesc"+valc).val();
                        $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/3",
                            {"changedesc":valu},
                        function(data){ 
                            if(data.count==1){ 
                                $("#referanceno"+valc).show();
                                $("#referanceno"+valc).attr("required",true);
                            }
                            else if(data.count ==0){ 
                                $("#referanceno"+valc).hide();
                                
                                $("#referanceno"+valc).val('');
                                $("#referanceno"+valc).attr("required",false);
                            }
                        },"json");
            }
            function getdescnew(vc,vcx){
                $.ajaxSetup({async:false});
                        var valu=$("#d_docno"+vc).val();
                        var valu_new=$("#subitem"+vcx).val(); //alert(valu_new);  
                        $.post("<?php echo base_url(); ?>index.php/ecm/getMatDescUOM",
                            {"mcode":valu,"table":'product_master'},
                        function(data){ 
                            if(data.desc=="error" && valu !=''){ 
                                alert("Material Description Not Exits");
                                $("#d_docno"+vc).val("");
                                $("#d_docname"+vc).val("");
                                $("#d_docuom"+vc).val("");
                                //$("#d_docno_main"+valu_new).val("");
                            }
                            else if(data.desc !="error"){ 
                                $("#d_docname"+vc).val(data.desc);
                                $("#d_docuom"+vc).val(data.uom);
                                duplicateno(vcx,vc);
                                /*childnew.push(valu);
                                //$("#d_docno_main"+valu_new).val(valu);
                                childnew.sort();
                                //alert(childnew);
                                var last=childnew[0];
                                for(var i=1;i<childnew.length;i++){ 
                                if(childnew[i] ==last){ alert("Duplicate Code");
                                $("#d_docno"+vc).val("");
                                $("#d_docname"+vc).val("");
                                $("#d_docuom"+vc).val("");
                                }
                                last=childnew[i];
                                }*/
                            }
                        },"json");
       //results=childnew.filter(function(itm,i){ return childnew.lastIndexOf(itm) == i && childnew.indexOf(itm) !=i;})
       //alert(results);
                     
                    }
            function duplicateno(vcx,vc){
                                var childnew =[];
                                for(var i=1;i<=$("#subitemcount"+vcx).val();i++){ 
                                    if($("#d_docno"+vcx+i).val() !=''){  
                                        childnew.push($("#d_docno"+vcx+i).val());
                                    }
                                }
                                
                                childnew.sort();
                                //alert(childnew);
                                var last=childnew[0];
                                for(var j=1;j<childnew.length;j++){ 
                                if(childnew[j] ==last){ alert("Duplicate Code");
                                    $("#d_docno"+vc).val("");
                                    $("#d_docname"+vc).val("");
                                    $("#d_docuom"+vc).val("");
                                    }
                                last=childnew[j];
                                }
            }        
            function addRowtnew1(valc)
            {   //alert(valc);
                if($('#jscriptrow'+valc).val() ==valc){ 
                
                
                    setTimeout(function(){
                    settablecolumnst1()    
                    },300);
                }
                $('#jscriptrow'+valc).val(valc+1); 
                
                
            }        
            function addRowt1()
            { 
                setTimeout(function(){
                   settablecolumnst1()    
                },300);
            }
            function settablecolumnst1(){
                var subasst1=$("#subasst1").val();
                if(subasst1==''){
                    subasst1=0;
                }
                var k=parseInt(subasst1)+1;
                //onblur="getdesc('+k+');"
$("#subassTablet1").append('<tr id="currAsst1'+k+'"><td><select style="width :70px;" name="header[]" \n\
id="header'+k+'" required="" onchange="masterdata('+k+');">'+category2+'</select><input type="hidden" id="jscriptrow'+k+'" value="'+k+'"/></td>\n\
<td><select style="width :100px;" name="itemcategory[]" \n\
id="itemcategory'+k+'" required="" onchange="enbaledata('+k+',1);"><option value="">--Select--</option></select></td>\n\
<td><input class="cntrows" style="width :90px;" type="text" name="docno[]" id="docno'+k+'" required \n\
onclick="exldata('+k+',1)" onblur="getdesc('+k+');" maxlength="" ></td>\n\
<td><span class=""    style="font-size: 15px;  cursor: pointer; " id="'+k+'"  >\n\
<img src="<?php echo base_url(); ?>/public/images/search5.png" width="30" height="30" onclick="desc_popup('+k+');"/></span>\n\
<!--<input type="button"  id="openmat'+k+'"  onclick="desc_popup('+k+');" value=".." class="form-submit-ajax">--></td>\n\
<td><input style="width :90px;" type="text" name="doc_name[]" id="doc_name'+k+'" readonly  \n\
maxlength="11"  onKeyPress=""  autocomplete="off"></td>\n\
<td><input style="width :50px;" type="text" name="doc_uom[]" id="doc_uom'+k+'" readonly>\n\
<input style="width :50px;" type="hidden" name="doc_ct[]" id="doc_ct'+k+'" readonly></td>\n\
<td><select style="width :50px;" name="revno[]" id="revno'+k+'" required="">'+category8+'</select></td>\n\
<td><select style="width :100px;" name="changedesc[]" id="changedesc'+k+'" required="" onchange="getrefactive('+k+');"><option value="">--SELECT--</option></select>\n\
<input type="text" hidden style="width :100px;" id="referanceno'+k+'" name="referanceno[]" placeholder="Reference No"/></td>\n\
<td><textarea style="width :90px; height :27px"  name="details[]" id="details'+k+'"  required></textarea></td>\n\
<td><select class="" style="width :100px;  " name="implementation[]" id="implementation'+k+'" required="" \n\
">'+category5+'</select></td>\n\
<td><input style="width :120px;" type="file" size="4" id="tabattach'+k+'" name="tabattach'+k+'" onchange="tabattachment('+k+');" /></td>\n\
<td><span id="unitremove'+k+'" onclick="removeSubRowt1('+k+')" style=" font-size: 12px; color: red; float:right;">\n\
<img src="<?php echo base_url(); ?>/public/images/onebit_33.png" class="cursor_pointer"  width="15" height="15"/>\n\
</span></td>\n\</tr>');
                $("#subasst1").val(k);
                $(".tab1").attr('disabled',true);
                if($('#locstatus').val() =='0'){  
                $('#implementation'+k+' option[value='+112+']').attr('selected',true);
                $('#implementation'+k).attr('disabled',true); 
                }
                
        }
        function removeSubRowt1(rowSubVal)
            { 
                $("#currAsst1"+rowSubVal).remove();
                if($('.cntrows').length=='0'){
                    $(".tab1").attr('disabled',false); 
                    $(".tab1").not(this).prop('checked',false);
                    $('#addSubAss').hide();
                }
            }
        
        function masterdata(rowid){
                   
                    var header=$("#header"+rowid).val();
                    if(header==343){
                        $("#tabattach"+rowid).fadeOut();
                    }else{
                        $("#tabattach"+rowid).fadeIn();
                    }
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+header,
                    type:'GET',
                    success:function result(data){   
                            $("#itemcategory"+rowid).empty();
                            $("#itemcategory"+rowid).append(data); 
                        }
                           });
        }
        function enbaledata(rowid,vald){
                    if(vald =='1'){ var field1="itemcategory";  var field="changedesc";  }
                    else if(vald =='2'){  var field1="bom_itemcategory";  var field="bom_changedesc"; }
                    var itemcategory=$("#"+field1+rowid).val();
//                    alert(itemcategory);
                    if(itemcategory==121||itemcategory==120||itemcategory==119||itemcategory==117||itemcategory==118||itemcategory==122||itemcategory==123){
                        $("#bomattach"+rowid).fadeOut();
                    }else{
                        $("#bomattach"+rowid).fadeIn();
                    }
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/enabledcategory/'+itemcategory,
                    type:'GET',
                    success:function result(data){
                        if(data=='1'){ 
                            //$("#implementation"+rowid).empty();
                            //$("#implementation"+rowid).append(data); 
                            $('#'+field+rowid+' option[value=112]').attr('selected',true);
                            $('#'+field+rowid).attr('disabled',true);
                            //$('#implementation'+rowid).empty().append($("<option></option>").val(112).html("NA"));
                        }
                        else{
                            $("#"+field1+rowid).attr('disabled',false);
                            var header=$("#"+field1+rowid).val();
                            $.ajax({ 
                                url:'<?php echo base_url(); ?>index.php/ecm/listcategory/'+header,
                                type:'GET',
                                success:function result(data){   
                                $('#'+field+rowid).empty();
                                $('#'+field+rowid).append(data); 
                                }
                                });
                            }    
                        }
                           });
        }
        function addRowtnew6(valc)
            {                 
                if($('#bomjscriptrow'+valc).val() ==valc){ 
                
                setTimeout(function(){
                   settablecolumnst6() ;
                },300);                
                }
                $('#bomjscriptrow'+valc).val(valc+1); 
                
            }
        function addRowt6()
            { 
                setTimeout(function(){
                   settablecolumnst6();
                },300);
                
            }
            function settablecolumnst6(){
                
                var subasst6=$("#subasst6").val();
                if(subasst6==''){
                    subasst6=0;
                }
                var k=parseInt(subasst6)+1;
                    
$("#subassTablet6").append('<tr id="currAsst6'+k+'" ><td><select style="width :100px;background-color: aquamarine;" name="bom_itemcategory[]" \n\
id="bom_itemcategory'+k+'" required="" onchange="enbaledata('+k+',2);;">'+category11+'</select><input type="hidden" id="bomjscriptrow'+k+'" value="'+k+'"/>\n\
<input type="hidden" id="subitemcount'+k+'" name="subitemcount'+k+'" value="0"/></td>\n\
<td style="width :10px;"><input class="cntrows6" style="width :90px; background-color:aquamarine;" type="text" name="bom_docno[]" id="bom_docno'+k+'" required  \n\
maxlength=""  onclick="exldata('+k+',2)"    onblur="getbomdesc('+k+');"></td>\n\
<td><span class="hy_class"    style="font-size: 15px;  cursor: pointer; " id="'+k+'"  >\n\
<img src="<?php echo base_url(); ?>/public/images/onebit_31.png" width="15" height="15"/></span></td>\n\
<td><span class=""    style="font-size: 15px;  cursor: pointer; " id="'+k+'"  >\n\
<img src="<?php echo base_url(); ?>/public/images/search5.png" width="30" height="30" onclick="desc_bompopup('+k+');"/></span>\n\
<!--<input type="button"  id="openmat'+k+'"  onclick="desc_bompopup('+k+');" value=".." class="form-submit-ajax"></td>-->\n\
<td><input style="width :100px;background-color: aquamarine;" type="text" name="bom_docname[]" id="bom_docname'+k+'" required="" readonly \n\
autocomplete="off"></td>\n\
<td><input style="width :50px;background-color: aquamarine;" type="text" name="bom_docuom[]" id="bom_docuom'+k+'" readonly>\n\
<input style="width :50px;" type="text" name="bom_doc_ct[]" id="bom_doc_ct'+k+'" readonly></td>\n\
<td><select style="width :50px; background-color:aquamarine;" name="bom_revno[]" id="bom_revno'+k+'" required="" \n\
>'+category8+'</select></td>\n\
<td><select style="width :100px; background-color:aquamarine;" name="bom_changedesc[]" id="bom_changedesc'+k+'" required="" onchange="removechilds('+k+')" \n\
><option value="">--SELECT--</option></select></td>\n\
<td><textarea style="width :100px; background-color:aquamarine;" name="bom_details[]" id="bom_details'+k+'" required=""  \n\
></textarea></td>\n\
<td><select style="width :100px;background-color: aquamarine;" name="bom_implementation[]" id="bom_implementation'+k+'" required="" \n\
>'+category5+'</select></td>\n\
<td><input type="file" size="4" id="bomattach'+k+'" name="bomattach'+k+'" onchange="bomattachment('+k+');"/></td>\n\
<td><span id="unitremove'+k+'" onclick="removeSubRowt6('+k+')" style=" font-size: 12px; color: red; float:right;">\n\
<img src="<?php echo base_url(); ?>/public/images/onebit_33.png" class="cursor_pointer"  width="15" height="15"/></span></td>\n\</tr>');
              $("#subasst6").val(k);
              $(".tab6").attr('disabled',true);
              if($('#locstatus').val() =='0'){  
                $('#bom_implementation'+k+' option[value='+112+']').attr('selected',true);
                $('#bom_implementation'+k).attr('disabled',true); 
              }
        }
        function removeSubRowt6(rowSubVal)
            { 
               var subitemcount=$("#subitemcount"+rowSubVal).val();
               var subitem=$("#subitem"+rowSubVal).val(); 
               for(var z=1;z<=subitemcount;z++){
                   $("#currAsstt6"+subitem+z).remove();
               }
               $("#currAsst6"+rowSubVal).remove();
               
               
               if($('.cntrows6').length=='0'){
                    $(".tab6").attr('disabled',false); 
                    $(".tab6").not(this).prop('checked',false);
                    $('#addSubAss6').hide();
                }
            }
            function removeSubRowtt6(rowSubVal)
            { 
                $("#currAsstt6"+rowSubVal).remove();
            }
            function removechilds(rowSubVal){ 
                 var valc=$('#bom_changedesc'+rowSubVal).val();
                 $.post("<?php echo base_url(); ?>index.php/ecm/getfromlogic/13",
                                    {"changedesc":valc},
                                function(data){ 
                                    if(data.count ==1){  $(".remove"+rowSubVal).remove(); }
                                },"json");
            }
            function addRowp1()
            { 
                setTimeout(function(){
                   settablecolumnsp1()    
                },300);
            }
            function settablecolumnsp1(){                
                var subassp1=$("#subassp1").val();
                if(subassp1==''){
                    subassp1=0;
                }
                var k=parseInt(subassp1)+1;                
$("#subassTablep1").append('<tr id="currAssp1'+k+'"><td><select class="cntrowsp" style="width :90%;" name="ecm_project[]" \n\
id="ecm_project'+k+'" required="" onchange="return getlistprojects(this.value,'+k+');">'+projects+'</select></td>\n\
<td><select class="" style="width :90%;" name="ecm_project_sub[]" id="ecm_project_sub'+k+'" required=""><option value="">--SELECT--</option></select></td>\n\
<td><span id="unitremove'+k+'" onclick="removeSubRowp1('+k+')" style=" font-size: 12px; color: red; float:right;">\n\
<img src="<?php echo base_url(); ?>/public/images/onebit_33.png" class="cursor_pointer"  width="15" height="15"/>\n\
</span></td>\n\</tr>');        
                $("#subassp1").val(k);
                $(".tabp1").attr('disabled',true);
        }
        function getlistprojects(valc,vald){ 
             var locs="";
                    $.ajax({ 
                    url:'<?php echo base_url(); ?>index.php/ecm/getsubprojects/'+valc,
                    type:'GET',
                    success:function result(data){    $("#ecm_project_sub"+vald).empty(); $("#ecm_project_sub"+vald).append(data);
            }
                           });
        }
        function removeSubRowp1(rowSubVal)
            { 
                $("#currAssp1"+rowSubVal).remove();
                if($('.cntrowsp').length=='0'){
                    $(".tabp1").attr('disabled',false); 
                    $(".tabp1").not(this).prop('checked',false);
                    $('#addSubAssp').hide();
                }
            }
            function addRowa1()
            { 
                setTimeout(function(){
                   settablecolumnsa1()    
                },300);
            }
            function settablecolumnsa1(){
                
                var subassa1=$("#subassa1").val();
                if(subassa1==''){
                    subassa1=0;
                }
                var k=parseInt(subassa1)+1;
                
$("#subassTablea1").append('<tr id="currAssa1'+k+'"><td><input class="cntrowa" type="file" id="attach'+k+'" name="attach'+k+'" size="6" onchange="attachment('+k+');" /></td>\n\
<td><span  id="name_file_one'+k+'"></span></td>\n\
<td><span id="unitremove'+k+'" onclick="removeSubRowa1('+k+')" style=" font-size: 12px; color: red; float:right;">\n\
<img src="<?php echo base_url(); ?>/public/images/onebit_33.png" class="cursor_pointer"  width="15" height="15"/>\n\
</span></td>\n\</tr>');        
                $("#subassa1").val(k);
                $(".taba1").attr('disabled',true);
        }
        function removeSubRowa1(rowSubVal)
            { 
                $("#currAssa1"+rowSubVal).remove();
                if($('.cntrowa').length=='0'){
                    $(".taba1").attr('disabled',false); 
                    $(".taba1").not(this).prop('checked',false);
                    $('#addSubAssa').hide();
                }
            }
            function addRowr1()
            { 
                setTimeout(function(){
                   settablecolumnsr1()    
                },300);
            }
            function settablecolumnsr1(){
                
                var subassr1=$("#subassr1").val();
                if(subassr1==''){
                    subassr1=0;
                }
                var k=parseInt(subassr1)+1;
                
$("#subassTabler1").append('<tr id="currAssr1'+k+'"><td><select class="cntrowr"  style="width :110px;" name="loc[]" \n\
id="loc'+k+'"  onchange="getDepartmets('+k+');">'+locs+'</select></td>\n\
<td><select style="width :110px;" name="dept[]" \n\
id="dept'+k+'"  onchange="getusers('+k+');"><option value="">--Select--</option></select></td>\n\
<td><input type="text"  style="width:60px;" id="ass_empcode'+k+'" name="ass_empcode'+k+'" onchange="getEMPname('+k+');"/>\n\
<select style="width :110px;" name="ass_empname[]" id="ass_empname'+k+'" required="" onchange="getempcode('+k+');">'+emps+'</select></td>\n\
<td><span id="unitremove'+k+'" onclick="removeSubRowr1('+k+')" style=" font-size: 12px; color: red; float:right;">\n\
<img src="<?php echo base_url(); ?>/public/images/onebit_33.png" class="cursor_pointer"  width="15" height="15"/>\n\
</span></td>\n\</tr>');
        
                $("#subassr1").val(k);
                $(".tabr1").attr('disabled',true);
                
        }
        function removeSubRowr1(rowSubVal)
            { 
                $("#currAssr1"+rowSubVal).remove();
                if($('.cntrowr').length=='0'){
                    $(".tabr1").attr('disabled',false); 
                    $(".tabr1").not(this).prop('checked',false);
                    $('#addSubAssr').hide();
                }
            }
            function getEMPname(rowid){
                var valu=$('#ass_empcode'+rowid).val();
                $.ajax({
                    type:'POST',
                    url:'<?php echo base_url(); ?>index.php/drawing_tot/getname/'+valu,
                    success:function result(data){ 
                        if(data=="error"){
                                alert('Emp number is wrong please enter correct emp number');
                                $('#ass_empcode'+rowid).val('');return false;
                            }else{
                                $("#ass_empname"+rowid+" option[value='"+valu+"']").attr('selected',true);
                                }
                         }
                    });
                }
                 function getDepartmets(rowid){
                    var loc=$("#loc"+rowid).val(); 
                    $.ajax({
                        url:'<?php echo base_url(); ?>index.php/ecm/getDepartmets/'+loc,
                        type:'POST',
                        success:function result(data){
                            $("#dept"+rowid).empty();
                            $("#dept"+rowid).append(data);
                        }
                    });
                 }
                 function getusers(rowid){
                    var dept=$("#dept"+rowid).val(); 
                    $.ajax({
                        url:'<?php echo base_url(); ?>index.php/ecm/dept_users/'+dept,
                        type:'POST',
                        success:function result(data){ 
                            $("#ass_empname"+rowid).empty();
                            $("#ass_empname"+rowid).append(data);
                        }
                    });
                 }
                 function getempcode(rowid){
                    $("#ass_empcode"+rowid).val($("#ass_empname"+rowid).val());
                 }
                 function attachment(rowid){ 
                     var size=$('#attach'+rowid)[0].files[0].size/1024576;
                     var totsize=size.toFixed(2);
                     if(totsize>100){ 
                     $("#val1").html("File size should be less than 100MB");
                     $('#attach'+rowid).val(''); }
                     else{ $("#val1").html(""); $('#name_file_one'+rowid).html($('#attach'+rowid).val()); }
                 }
                 function tabattachment(rowid){ 
                     var size=$('#tabattach'+rowid)[0].files[0].size/1024576;
                     var totsize=size.toFixed(2);
                     if(totsize>100){ 
                     $("#val1").html("File size should be less than 100MB");
                     $('#tabattach'+rowid).val(''); }
                     else{ $("#val1").html(""); }
                 }
                 function bomattachment(rowid){ 
                     var size=$('#bomattach'+rowid)[0].files[0].size/1024576;
                     var totsize=size.toFixed(2);
                     if(totsize>100){ 
                        $("#val1").html("File size should be less than 100MB");
                        $('#bomattach'+rowid).val(''); }
                     else{ $("#val1").html(""); }
                 }
                 function validation(){
                     var length=$('.cntrows6').length;
                     for(var n=0;n<=length;n++){
                         $('#d_docno_main'+n).val($('#bom_docno'+n).val());
                     }        
                 }
                 function isNumerickey(evt)
                {
                    var charCode=(evt.which)?evt.which:event.keyCode;
                    if(charCode!=46 && charCode>31 && (charCode<48 || charCode>57)){
                        return false;
                    }
                    return true;
                }
                function disstoptextbox(val){
                    $('#ehsyes').hide();
                    $('.ehsyesfield').hide();
                    $('#ehs_type').attr('required',false);
                    $('#ehsyes').val('');
                    $('#ehs_type').val('');
                    if(val==1){
                        $('#ehsyes').show();
                        $('.ehsyesfield').show();
                        $('#ehs_type').attr('required',true);
                    }
                }
        </script>
             
         <style>
             
            .tabs-menu{
                height :10px;
                float: left;
                clear: both;
                font-size: 12px;
                margin-top: 10px;
            }
            .tabs-menu dd {
                height :20px;
                line-height: 18px;
                float: left;
                background-color: #6633ff;
                border-top: 1px solid #d4d4d1;
                border-right: 1px solid #d4d4d1; 
                border-left: 1px solid #d4d4d1;
                margin-right: -40px;
                
            }
            .tabs-menu dd current {
                position: relative;
                background-color: #fff;
                border-bottom: 1px solid #fff;
                z-index: 5;
            }
            .tabs-menu dd label {
                padding: 5px;
                text-transform: uppercase;
                color: #fff;
                text-decoration: none;
            }
            .tabs-menu current label { 
                color: #2e7da3;
            }
            .tabs{
                border: 1px solid #d4d4d1;
                background-color: #fff;
                float: left;
                margin-bottom:  20px;
                width: auto;
               
                
            }
            .tab-content{
                margin-left: 40px;
                height: 325px;
                overflow: auto; 
                overflow-x: hidden;
                width: 93%; 
               /* overflow-x: hidden; width: 95%; padding: 20px;*/ 
                float: left;
                display: none;
                margin-top: 0px;
             }
            #tabp-1{
                display: block;
            }
            .selectproblem option{
                width: 100px;
                height: 30px;
                text-wrap: avoid;
            }
        </style>
    </head>
	
				 
<body style=" height: 95%; font-family: Arial;  overflow-x: hidden;">
    <div id="form-validate">
        <label id="errortext">Please Enter Field </label>                
    </div>
    <div class="bodybg" style="overflow-x: hidden;" >
        <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
           <fieldset><legend>ECM Request &nbsp;&nbsp;&nbsp;
                   <input type="hidden" id="empcode" name="empcode" value="<?php echo $empcode; ?>" />
                   <input type="hidden" id="uniq_id" name="uniq_id" value="<?php echo $uniq_id; ?>" />
               </legend>
               <?php if($draft<6){ ?>
               
               <div>
               &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
               <span ><input type="submit"   class="form-submit" name="btnSubmit" id="btnSubmit" value="Release" onclick=""></span>
               <?php if($ecrdeptactive =='1'){ ?><span  style="font-weight: bold;font-size: 12px;">&nbsp;&nbsp;&nbsp;&nbsp;Execute By Own &nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" id="self" name="self"/></span><?php } ?>
               <span style="float:right;"><input type="submit" class="form-submit" name="btndraft" id="btndraft"   value="Draft" />
                  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; </span></div>
				  
				  
				  
				  
				  
				  
               <div id="openaction6" width="80%" style="float: left;position: relative; " class="c2">
                   <table    style="font-size: 12px;  " cellpadding='10'>
                     
                   <tr style="font-weight: bold;">
                        <td style="padding-left: 25px;" class="">Name of the PCB<br/>/ Module/ Unit<font color="#FF0000">*</font></td>
                        <td>&nbsp;<textarea style='width :149px; height:27px;' id="name_pcb" name="name_pcb" required  ></textarea></td>
                        <td  style="padding-left: 25px;" class="">Reason For Change<font color="#FF0000">*</font></td>
                        <td>&nbsp;<textarea style='width :149px; height:27px;' id="reason" name="reason" required  ></textarea></td>
                        <td  style="padding-left: 25px;" class="">Root Cause<font color="#FF0000">*</font></td>
                        <td>&nbsp;<textarea style='width :149px; height:27px;' id="root_cause" name="root_cause" required  ></textarea></td>
                        <!--<td style="padding-left: 25px;" class="">Ecr Type<font color="#FF0000">*</font></td>
                        <td><?php echo $ecr_type; ?></td>-->
                        
                        
                        
                   </tr>
                   <tr style="font-weight: bold;">
                        <td style="padding-left: 25px;" class="">ECR Category<font color="#FF0000">*</font></td>
                        <td><?php echo $category; ?></td>
                        
                        <td style="padding-left: 25px;" class="ref_no" hidden>Point No<font color="#FF0000">*</font></td>
                        <td hidden  class="ref_no"><input type="text"  id="ref_no" name="ref_no"/></td>
                        <td style="padding-left: 25px;" class="ref_no" hidden>Meeting Date<font color="#FF0000">*</font></td>
                        <td hidden  class="ref_no"><input type="text"  id="m_date" name="m_date"/></td>
                        <td style="padding-left: 25px;" class="ref_dr" hidden>
                           Notification To And Agreement<br> 
                           With Customers Or Authorities <font color="#FF0000">*</font></td>
                        <td class="ref_dr" hidden><?php echo $applicable; ?></td>
                        <td  style="padding-left: 25px;" class="ref_atr" hidden><input  type="file" id="applicable_attach" name="applicable_attach" size="10" /></td>
                        <td class="ref_atr" hidden></td>
                        <td style="padding-left: 25px;" class="">Is this change<br/> impact on EHS<font color="#FF0000">*</font></td>
                        <td style="padding-left: 25px;">
                            YES &nbsp;&nbsp;<input type="checkbox" id="ehs1" name="ehs" value="1" onclick="return disstoptextbox(1);"/>&nbsp;&nbsp;&nbsp;&nbsp;
                                 NO &nbsp;&nbsp;<input type="checkbox" id="ehs2" name="ehs" value="2" onclick="return disstoptextbox(2);"/><br/>
                                 <textarea id="ehsyes" name="ehsyes" hidden style='width :149px; height:27px;'> 
                                     
                                 </textarea>
                        </td>
                        <td style="padding-left: 25px;"  class="ehsyesfield" hidden>
                            EHS Type<font color="#FF0000">*</font>
                        </td>
                        <td style="padding-left: 25px;"  class="ehsyesfield" hidden>
                            <?php echo $ehs_type; ?>
                        </td>
                   </tr>
                   
                   <tr style="font-weight: bold;">
                       
                       <td style="padding-left: 25px;" class="" >FAI Requirement<font color="#FF0000">*</font></td>
                       <td class=""><?php echo $fyi; ?></td>
                       <td  style="padding-left: 25px;" class="fyi1" hidden>Change Validation Report<font color="#FF0000">*</font></td>
                       <td class="fyi1" hidden>&nbsp;<input type="file" id="cpaattachment" name="cpaattachment" size="10" /></td>
                       <td style="padding-left: 25px;"  class="fyi2" hidden>
                                 Required &nbsp;&nbsp;<input type="checkbox" id="cfyi1" name="cfyi" value="1"/>
                            <br/>Not Required &nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" id="cfyi2" name="cfyi" value="2" /></td>
                       <td id="tdjustification" hidden>&nbsp;<textarea style='width :149px; height:27px;' id="justification" name="justification" placeholder="Justification" ></textarea>
                       </td><td id="tdfaicat" hidden>&nbsp;<?php echo $faicat; ?></td>
                   <?php if($design_conf=='1'){ ?>    
                    <td style="padding-left: 25px;" class="">Field Compatibility<font color="#FF0000">*</font></td>
                    <td><?php echo $field_compatibility; ?></td>
                    <td style="padding-left: 25px;" class="field_compatibility_remarks"  hidden >List Of Items To Be Required<br>  
                        To Replace The Existing One</td>
                    <td class="field_compatibility_remarks" hidden>&nbsp;<textarea style='width :149px; height:27px;' id="field_compatibility_remarks" name="field_compatibility_remarks"  ></textarea></td>
                   <?php } ?>
                  </tr>
                  <?php if($design_conf=='1'){ ?>
                  <tr style="font-weight: bold;">
                      <td style="padding-left: 25px;" class="">Is Drawing Change Impact<br/> To Cost Estimation<font color="#FF0000">*</font></td>
                      <td><?php echo $cost_estimation; ?></td>
                      <td style="padding-left: 25px;" class="dcice" hidden>Estimation Details<font color="#FF0000">*</font></td>
                      <td class="dcice" hidden><?php echo $cost_estimation_field; ?></td>
                      <td style="padding-left: 25px;" class="" >Documents To Be <br/> Approved By<font color="#FF0000">*</font></td>
                      <td   class="">
                           &nbsp;&nbsp;DESIGNER &nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" id="design_check1" name="design_check" class="design_check" value="1"/>
                            ME &nbsp;&nbsp;<input type="checkbox" id="design_check2" name="design_check" class="design_check" value="2"/></td>
                      <td style="padding-left: 25px;" class="">Product Category<font color="#FF0000">*</font></td>
                      <td><?php echo $totdetails; ?></td>
                  </tr> 
                  <?php } ?>
                </table>
               </div>
             
               <br/>
               
               <br/>
               <span style="color: red; font-size:12px; font-weight: bold; float: left;">All BOMs(PCB,Module,Wiring,etc..) and PCB schematic are IP related documents, hence do not attach these documents in ECM module in any form</span>
               <div id="tabs-container" style=" margin: -36px; ">
               <dl class="tabs-menu" >
            <dd class="current">
               <input type="checkbox" id="#tabp-1" name="tabp-1" class="tabp1" /><label id="#tabp-1">Projects</label>
            </dd>
            <dd  >
               <input type="checkbox" id="#tab-1" name="taba11" class="tab1" value="5" /><label id="#tab-1">Documents</label>
            </dd>
            <dd>
               <input type="checkbox" id="#tab-6" name="tab-6" class="tab6" /><label id="#tab-6">BOM</label> 
            </dd>
            <dd >
               <input type="checkbox" id="#taba-1" name="taba-1" class="taba1"/><label id="#taba-1">Attachments</label>
            </dd>
            <dd >
               <input type="checkbox" id="#tabr-1" name="tabr-1" class="tabr1"/><label id="#tabr-1">ECR Ref To</label>
            </dd>
            </dl> 
            
            <div class="tab" >
                <div id="tab-1" class="tab-content">
                     <table class="inputTableSub" cellspacing="5" style=" width : 100%;  border-spacing: 0px; border: 1px solid #ADD8E6; font-size: 12px;" id="">
                     <thead  style=" background-color: #E6E6FA; font-weight: bold;">
                       <tr>
                            <td style="width:15px;">
                            <input type="hidden"  id="subasst1" name="subasst1" value='0' >    
                            <span hidden id="addSubAss" style=" font-size: 15px; cursor: pointer;"onclick="addRowt1()">
                            <img  src="<?php echo base_url(); ?>/public/images/onebit_31.png" width="15" height="15"/>
                            </span>Header<font color="#FF0000">*</font></td>
                            <td style="width:15px;">Category<font color="#FF0000">*</font></td>
                            <td style="width:15px;">Drg/Doc No<font color="#FF0000">*</font></td>
                            <td style="width:15px;"></td>
                            <td style="width:15px;">Description<font color="#FF0000">*</font></td>
                            <td style="width:5px;">UOM<font color="#FF0000">*</font></td>
                            <td style="width:5px;">Rev No<font color="#FF0000">*</font></td>
                            <td style="width:15px;">Desc Of Change<font color="#FF0000">*</font></td> 
                            <td style="width:15px;">Details<font color="#FF0000">*</font></td> 
                            <!--<td style="width:8px;">FAI For Revision<font color="#FF0000">*</font></td>
                            <td style="width:15px;">Impact <font color="#FF0000">*</font></td>-->
                            <td style="width:15px;">Stage Of Implementation<font color="#FF0000">*</font></td>
                            <td style="width:15px;">Attachment </td>
                            <td style="width:10px;"></td>
                       </tr>
                    </thead>
                    
                    <tbody id="subassTablet1"  style="  " > 
                        <tr>
                            
                        </tr>
                    </tbody>
                    
                </table>
                </div>
                
                <div id="tab-6" class="tab-content" >
                     <table class="inputTableSub" cellspacing="5" style=" width : 100%;border-spacing: 0px; border: 1px solid #ADD8E6;font-size: 12px;" id="">
                     <thead  style=" background-color: #E6E6FA; font-weight: bold;">
                       <tr>
                            <td style="width:15px;">
                                <span hidden  id="addSubAss6" style=" font-size: 15px; cursor: pointer;"onclick="addRowt6()">
                            <img src="<?php echo base_url(); ?>/public/images/onebit_31.png" width="15" height="15"/>
                            </span>Category<font color="#FF0000">*</font></td>
                            <td style="width:15px;">
                            <input type="hidden"  id="subasst6" name="subasst6" value='0' >    
                            BOM Code<font color="#FF0000">*</font>
                                <span hidden class="bom_sub"><br/>&nbsp;&nbsp;&nbsp;&nbsp;/Code</span></td>
                            <td style="width:5px;"></td>
                            <td style="width:5px;"></td>
                            <td style="width:15px;">BOM Desc<font color="#FF0000">*</font>
                                <span hidden class="bom_sub"><br/>&nbsp;&nbsp;&nbsp;&nbsp;/Description</span></td>
                            <td style="width:5px;">UOM<font color="#FF0000">*</font></td>
                            <td style="width:5px;">Rev No<font color="#FF0000">*</font>
                                <span hidden class="bom_sub"><br/>&nbsp;&nbsp;&nbsp;&nbsp;/Qty</span></td>
                            <td style="width:15px;">Desc Of Change<font color="#FF0000">*</font>
                                <span hidden class="bom_sub"><br/>&nbsp;&nbsp;&nbsp;&nbsp;/Add/Delete</span></td> 
                            <td style="width:15px;">Details
                            <span hidden class="bom_sub"><br/>&nbsp;&nbsp;&nbsp;&nbsp;/Location</span></td> 
                            <!--<td style="width:15px;">FAI For Revision<font color="#FF0000">*</font></td>-->
                            <td style="width:15px;">Stage Of Implementation<font color="#FF0000">*</font></td>
                            <td style="width:15px;">Attachment </td>
                            <td style="width:10px;"></td>
                       </tr>
                    </thead>
                    
                    <tbody id="subassTablet6"  style="  " > 
                        <tr>
                            
                        </tr>
                    </tbody>
                    
                </table>
                </div>
                <div id="tabp-1" class="tab-content">
                     <table class="inputTableSub" cellspacing="5" style=" width : 20%;  border-spacing: 0px; border: 1px solid #ADD8E6; font-size: 12px;" id="">
                     <thead  style=" background-color: #E6E6FA; font-weight: bold;">
                       <tr>
                            <td style="width:15px;">
                            <input type="hidden"  id="subassp1" name="subassp1" value='0' >    
                            <span  id="addSubAssp" hidden style=" font-size: 15px; cursor: pointer;" onclick="addRowp1()">
                            <img  src="<?php echo base_url(); ?>/public/images/onebit_31.png" width="15" height="15"/>
                            </span>Projects<font color="#FF0000">*</font></td>
                            <td style="width:10px;">SubProject</td><td style="width:10px;"></td>
                       </tr>
                    </thead>
                    
                    <tbody id="subassTablep1"  style="  " > 
                        <tr>
                            
                        </tr>
                    </tbody>
                    
                </table>
                </div>
                
                <div id="taba-1" class="tab-content">
                     <table class="inputTableSub" cellspacing="5" style=" width : 30%;  border-spacing: 0px; border: 1px solid #ADD8E6; font-size: 12px;" id="">
                     <thead  style=" background-color: #E6E6FA; font-weight: bold;">
                       <tr>
                            <td style="width:15px;">
                            <input type="hidden"  id="subassa1" name="subassa1" value='0' >    
                            <span hidden id="addSubAssa" style=" font-size: 15px; cursor: pointer;" onclick="addRowa1()">
                            <img  src="<?php echo base_url(); ?>/public/images/onebit_31.png" width="15" height="15"/>
                            </span>Attachment<font color="#FF0000">*</font></td>
                            <td style="width:10px;">Name</td>
                            <td style="width:10px;"></td>
                       </tr>
                    </thead>
                    
                    <tbody id="subassTablea1"  style="  " > 
                        <tr>
                            
                        </tr>
                    </tbody>
                    
                </table>
                </div>
                <div id="tabr-1" class="tab-content">
                     <table class="inputTableSub" cellspacing="5" style=" width : 60%;  border-spacing: 0px; border: 1px solid #ADD8E6; font-size: 12px;" id="">
                     <thead  style=" background-color: #E6E6FA; font-weight: bold;">
                       <tr>
                            <td style="width:15px;">
                            <input type="hidden"  id="subassr1" name="subassr1" value='0' >    
                            <span hidden id="addSubAssr" style=" font-size: 15px; cursor: pointer;" onclick="addRowr1()">
                            <img  src="<?php echo base_url(); ?>/public/images/onebit_31.png" width="15" height="15"/>
                            </span>Location</td>
                            <td style="width:15px;">Department</td>
                            <td style="width:15px;">Information To Associate<font color="#FF0000">*</font></td>
                           
                            <td style="width:10px;"></td>
                       </tr>
                    </thead>
                    
                    <tbody id="subassTabler1"  style="  " > 
                        <tr>
                            
                        </tr>
                    </tbody>
                    
                </table>
                </div>
            </div>
        </div>
               
                <input type="hidden" value="0" id="inc" name="inc">
                <input type="hidden" value="<?php echo $locstatus; ?>" id="locstatus" name="locstatus">
                
               <?php }else{ ?>
                <div style=" background:  #00cc33; width: 470px; border-radius: 10px; height: 18x; padding-left: 35px; position: absolute; 
                     top: 550px;
                     left: 270px;" id="closesucc">
                More than five ecr draft's not allowed please release draft ecr's.
                </div>
           <?php  } echo "<br/>"; ?>
                
           </fieldset>
            
               <!--<div style=" background:   #ff6666 ; width: 470px; border-radius: 10px; height: 18x; padding-left: 35px; position: absolute; 
                    /*top: 88px;*/
                     left: 270px;" id="val1">
            </div>--> 
            <?php if($this->uri->segment(3) ==1) { ?>
            <div style=" background:  #00cc33; width: 470px; border-radius: 10px; height: 28x; padding-left: 35px; position: absolute; 
                     top: 550px;
                     left: 270px;" id="closesucc">
                Released successfully with ECR NO - <?php echo date('m').date('y')." - ".$this->uri->segment(4)." - ".$this->uri->segment(5); ?>
                </div><!--<h4 style=" background:  #00cc33; width: 470px; border-radius: 10px;  position: relative; 
                     bottom:200px;
                    " id="closesucc">
                Released successfully with ECR NO - <?php echo date('m').date('y')." - ".$this->uri->segment(4)." - ".$this->uri->segment(5); ?>
                   </h4>-->
            <?php } ?>
           
            
           
              <span  style=" background:   #ff6666 ; width: 470px; border-radius: 10px; height: 28x; padding-left: 35px; position: absolute; top: 550px;
                    left: 270px;" id="val1"></span> 
            </form>
        
        </div>
 </body>
 <script>
 function handlePaste(e){  
                    $.ajaxSetup({async:false});
                    var place1;  var place2; var place3;      
                    if(globalplace==1){
                        var place1="docno";
                        var place2="doc_name";
                        var place3="doc_uom";
                    }
                    else if(globalplace==2){
                        var place1="bom_docno";
                        var place2="bom_docname";
                        var place3="bom_docuom";
                    }
                    
                    var clipboardData, pastedData;
                    e.stopPropagation();
                    e.preventDefault();
                    //clipboardData = e.clipboardData;
                    pastedData = e.clipboardData.getData('Text');
                    //alert(pastedData);
                    
                    var string=pastedData.split("\n");
                     var val=[];var val_desc=[];var val_uom=[];
                       
                    for(var i=0;i<string.length;i++){ 
                    var val=string[i].trim();//alert(val);    
                    if(val != ''){
                        var valu=val;    
                        $.post("<?php echo base_url(); ?>index.php/ecm/getMatDescUOM",
                            {"mcode":valu},
                        function(data){ 
                            if(data.desc !="error"){ //alert(data.desc);
                                val_desc.push(data.desc);
                                val_uom.push(data.uom);
                                }
                            },"json");
                        var pos=Number(globalva)+Number(i);
                        $('#'+place1+pos).val(val); 
                        $("#"+place2+pos).val(val_desc[i]);
                        $("#"+place3+pos).val(val_uom[i]);
                                
                        }
                    }
                }
 function handlePastenew(e){  
                    $.ajaxSetup({async:false});
                     
                    //alert(globalva); 
                    var clipboardData, pastedData;
                    e.stopPropagation();
                    e.preventDefault();
                    //clipboardData = e.clipboardData;
                    pastedData = e.clipboardData.getData('Text');
                    //alert(pastedData);
                    //string=[];
                    var  string=pastedData.split("\n");
                    
                     var val=[];var val_desc=[];var val_uom=[];
                     string=string.slice(0,-1);
                     //string=string.reverse();
                     //var newarr=string.join(',').split('');
                     
                    //alert(string);
                     
                    for(var i=string.length;i>0;i--){ 
                    var val=string[i-1].trim();  
                    if(val != ''){
                        var valu=val;    
                        $.post("<?php echo base_url(); ?>index.php/ecm/getMatDescUOM",
                            {"mcode":valu},
                        function(data){ 
                            if(data.desc !="error"){ //alert(data.desc);
                                //val_desc.push(data.desc);
                                //val_uom.push(data.uom);
                                val_desc=data.desc;
                                val_uom=data.uom;
                                }
                            },"json");
                        var pos=Number(globalva)-Number(i-1);//alert(pos);
                        $('#d_docno'+pos).val(val); 
                        $("#d_docname"+pos).val(val_desc);
                        $("#d_docuom"+pos).val(val_uom);
                                
                        }
                    }
                }               
                   
               
                
        </script>
</html>