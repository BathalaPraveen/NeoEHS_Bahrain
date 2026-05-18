

<style>
   .newhr {
   margin-top: 15px;
   margin-bottom: 15px;
   border-color: white;
   }
   .card-header{
   color: #fff;
   background-color: #007bff;
   }
   .card-link{
   color: #fff;
   }
   .card-header a:hover{
   color: #fff;
   }
   .red{
   color:red;
   }
   .partsImg {
    width: 80px;
    height: 100px;
}
#review_save {
    margin-bottom: 10px;
}
.col-md-5 {
    margin-left: 10px;
}
.row.headingStylss {
    margin: 19px;
    color: #2768ad;
    margin-left: -10px;
}
   
</style>
<?php
   
  //echo 'M<pre>';print_r($_SESSION);exit;
   $userName = $_SESSION['emp_details']->EMP_NAME;
   $currentDate = date('d-m-Y h:i:s');
  // echo 'M<pre>';print_r($userName);exit;
   $eventDate = postData($editData, 'eventDate', $this->input->post('eventDate'));
   $INCIDENT_ID = postData($editData, 'INCIDENT_ID', $this->input->post('INCIDENT_ID'));
   $eventTime = postData($editData, 'EVENT_TIME', $this->input->post('eventTime'));
   $locid = postData($editData, 'LOCATION_ID', $this->input->post('eventLocation'));
   $speclocid = postData($editData, 'SPECIFIC_LOCATION_ID', $this->input->post('specificLocation'));
   $speclocother = postData($editData, 'SPECIFIC_LOCATION_OTHER', $this->input->post('specificlocother'));
   
   $employeeId = postData($editData, 'EMPLOYEE_ID', $this->input->post('employeeId'));
   $employeeName = ($editData->persons[0]->PERSON_NAME);
   $designation = ($editData->persons[0]->DESINATION);
   $employeephnNoo = ($editData->persons[0]->PHONE_NO);
   $descriptionForCompentency = (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['COMPETENCY_RECORDS']:""); 
   $ImmediateCauseDescrp = (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['IMMEDIATE_CAUSES']:"");
   $RootCauseOfSummary = (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['POSSIBLE_ROOT_CAUSES']:"");
   $ContributingSummary = (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['CONTRIBUTE_CAUSAL_FACTOR']:"");
   $RecomendationSummary = (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['INVEST_PROPOSED_ACTION']:"");
   $IncidentActivity = (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['ACTIVITY']:"");
   $IncidentEmpCount = (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['EMP_CONT']:"");
   
   // echo 'Mahi<pre>';print_r($ImmediateCauseDescrp);exit;
   // echo 'M<pre>';print_r($editData->persons[0]->PHONE_NO);exit;
   
   ?>

<div class="wrapper">
   <!-- Content Wrapper. Contains page content -->
   <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <!-- Main content -->
      <section class="content">
         <div class="" style="margin-top:10px;">
      <?php echo $this->session->flashdata('incflash'); ?>
            </div>
         <div id="accordion" class="incidentAccordion">
            <div class="row">
               <div class="col-md-12">
                  <div class="" style="margin-top:10px;">
                     <?php
                        echo $this->session->flashdata('flashmsg');
                        ?>
                  </div>
                  <div class="card card-headprimary">
                     <div class="row headingStyl">
                        <div class="col-md-12">
                           <h4><?php echo $title; ?></h4>
                           <a href="<?php echo $backUrl ?>"><button type="button" class="btn btn-primary backBtns">Back</button></a>
                        </div>
                     </div>
                     <div class="card-body">
                        <?php
                           $action = (isset($id) && $id != "") ? 'incident/investSave/' . $id : 'incident/investSave';
                           $attr = [
                               'class' => 'form-horizontal',
                               'id' => 'investform',
                               'autocomplete' => 'off'
                           ];
                           echo form_open_multipart($action, $attr);
                           ?>
                        <div class="card ">
                           <div class="card-header ">
                              <a class="card-link " href="javascript:void(0)" >
                              1. Basic Facts<span class="float-right"></span>
                              </a>
                           </div>
                           <div id="section_1" class="collapse multi-collapse show" data-parent="#accordion">
                              <div class="card-body">
                                 <div class="row">
                                    <div class="col-md-3">
                                       <label>Event Date <?php echo REQUIRED; ?></label>
                                       <div>
                                          <?php
                                             $data = [
                                                 'name' => 'eventDate',
                                                 'id' => 'eventDate',
                                                 'class' => 'form-control',
                                                 'value' => $eventDate
                                             ];
                                             echo form_input($data);
                                             ?>							
                                       </div>
                                    </div>
                                    <div class="col-md-3">
                                       <label>Event Time <?php echo REQUIRED; ?></label>
                                       <?php
                                          $data = [
                                          'name' => 'eventTime',
                                          'id' => 'eventTime',
                                          'class' => 'form-control',
                                          'value' => $eventTime
                                          ];
                                          echo form_input($data);
                                          ?>
                                    </div>
                                    <div class="col-md-3">
                                       <label>Event Location <?php echo REQUIRED; ?></label>
                                       <?php
                                          $editLoc = $locid;
                                          $options = $getLoc;
                                          $extra = 'class="form-control" id="eventLocation"';
                                          echo form_dropdown('eventLocation', $options, $editLoc, $extra);
                                          ?>
                                    </div>
                                    <div class="col-md-3">
                                       <label>Specific Location <?php echo REQUIRED; ?></label>
                                       <?php
                                          $editLoc = $speclocid;
                                          $extra = 'class="form-control" id="specificLocation"';
                                          $getSpecLoc = $getSpecLoc + ['-1' => 'Other'];
                                          echo form_dropdown('specificLocation', $getSpecLoc, $editLoc, $extra);
                                          ?>
                                       <br>
                                       <?php
                                          $dnone = ($speclocid == -1) ? '' : 'd-none';
                                          $data = [
                                          'name' => 'specificlocother',
                                          'id' => 'specificlocother',
                                          'class' => 'form-control ' . $dnone,
                                          'value' => $speclocother
                                          ];
                                          echo form_input($data);
                                          ?>
                                    </div>

                                 </div>
                                 <div class="row">
                                    <div class="col-md-3">
                                       <label>Work related <?php echo REQUIRED; ?></label>
                                       <div>
                                          <div class="form-check-inline">
                                             <input class="form-check-input" type="radio" id="idworkrelatedY" name="workrelated" value="Y"<?php if(isset($detail['IncidentInvestigationData']['INCIDENT_WORK_RELATED'])){echo $detail['IncidentInvestigationData']['INCIDENT_WORK_RELATED']=='Y'?'checked':'';}?> >
                                             <label class="form-check-label" for="idworkrelatedY">
                                             Yes
                                             </label>
                                          </div>
                                          <div class="form-check-inline">
                                             <input class="form-check-input" type="radio" id="idworkrelatedN" name="workrelated" value="N"<?php if(isset($detail['IncidentInvestigationData']['INCIDENT_WORK_RELATED'])){echo $detail['IncidentInvestigationData']['INCIDENT_WORK_RELATED']=='N'?'checked':'';}?>>
                                             <label class="form-check-label" for="idworkrelatedN">
                                             No
                                             </label>
                                          </div>
                                          <span class="error idtype1error"></span>	
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row mt-2">
                                    <div class="col-md-12">
                                       <label>Activity <?php echo REQUIRED; ?></label><br>
                                       <?php
                                          $data = [
                                          'name' => 'activity',
                                          'class' => 'form-control',
                                          'rows' => 3,
                                          'value' => $IncidentActivity,
                                          ];
                                          echo form_textarea($data);
                                          ?>
                                    </div>
                                 </div>
                                 <div class="row mt-2">
                                    <div class="col-md-12">
                                       <label>Employee/Contractor <?php echo REQUIRED; ?></label><br>
                                       <?php
                                          $data = [
                                          'name' => 'empcont',
                                          'class' => 'form-control',
                                          'rows' => 3,
                                          'value' => $IncidentEmpCount,
                                          ];
                                          echo form_textarea($data);
                                          ?>
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                       <?php
                                          $data = [
                                          'name' => 'INCIDENT_ID',
                                          'id' => 'INCIDENT_ID',
                                          'class' => 'form-control',
                                           'type' => 'hidden',
                                          'value' => $INCIDENT_ID
                                          ];
                                          echo form_input($data);
                                          ?>
                                    </div>
                              </div>
                           </div>
                        </div>


                      


                        <!-- Mahima -->

                        <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           2. Incident Classification<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_2" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <label></label>
                                       <table>
                                        <?php $i=1; ?>
                                        <tr>
                                        <th> Select All&nbsp;&nbsp;&nbsp;&nbsp;<input type="checkbox" name=""  class="checkAllClass" value=""></th>
                                        </tr>

                              <?php if(isset($incidentClassification)){ foreach($incidentClassification as $ic){
                                  ?>
                                <tr id="<?php echo $i ?>">
                               <br><td><input type="checkbox" name="CLASSFICATION_MST_ID[<?php echo $ic['CLASSFICATION_MST_ID']; ?>]"  id="nostyle_chk<?php echo $i  ?>" class="incidentClass" value="<?php echo $ic['CLASSFICATION_MST_ID']; ?>">&nbsp;&nbsp;<?php echo $ic['CLASSFICATION_NAME']; ?></td></br>

                                 </tr>
                                 </table>


                              <?php  $i++; }} ?>
                                    
                                 </div>
                                
                              </div>
                              
                              
                           </div>
                        </div>
                     </div>


                           <div class="card ">
                           <div class="card-header ">
                              <a class="card-link " href="javascript:void(0)" >
                                 3. Supervisor/Superior details
                                 <span class="float-right">
                                    <div class="btn btn-warning btn-sm " id="addSuperDet">Add</div>
                                 </span>
                              </a>
                           </div>
                           <div id="section_3" class="collapse multi-collapse show" data-parent="#accordion">
                              <div class="card-body">
                                 <div class="row superiorInfo">
                                    <table class="table table-bordered supervisorTable">
                                       
                                         
                                             <?php $n = (isset($detail['superiorAllDetails'])&&count($detail['superiorAllDetails']))?count($detail['superiorAllDetails']):1;
                                                for($i=0;$i<$n;$i++){ ?>  
                                                   <tr id="Rowhide<?php echo $i ?>">
                                                          
                                            <div class="col-md-3">                
                                             <td>
                                                <label>Employee id <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <input type = "text" alt="<?php echo $i;?>"  name= "superiorDatas[<?php echo $i ?>][supEmployeeId]" class="form-control SupervisorempIds" id="SupervisorempIds<?php echo $i ?>" value="<?php echo isset($detail['superiorAllDetails'][$i]['EMP_ID'])?$detail['superiorAllDetails'][$i]['EMP_ID']:''?>">
                                                </div>
                                                 </td>	
                                          </div>
                                         																										  
                                          <div class="col-md-3">
                                             <td>
                                                <label>Name <?php echo REQUIRED; ?></label>
                                                <div>
                                                    <input type = "text" alt="<?php echo $i;?>" minlength="2" maxlength="50"  name= "superiorDatas[<?php echo $i ?>][supEmployeeName]" class="form-control SupervisorempName" id="SupervisorempName<?php echo $i ?>" value="<?php echo isset($detail['superiorAllDetails'][$i]['NAME'])?$detail['superiorAllDetails'][$i]['NAME']:''?>">
                                                </div>
                                                </td>
                                          </div>
                                          
                                          <div class="col-md-3">
                                             <td>
                                                <label>Phone <?php echo REQUIRED; ?></label>
                                                <div>
                                                    <input type = "text" name= "superiorDatas[<?php echo $i ?>][mobile]" class="form-control mobile" maxlength="15"  id="mobile<?php echo $i ?>" value="<?php echo isset($detail['superiorAllDetails'][$i]['PHONE'])?$detail['superiorAllDetails'][$i]['PHONE']:''?>">
                                                </div>
                                             </td>
                                          </div>

                                          <div class="col-md-3">
                                             <td>
                                                <label>Present <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <div class="form-check-inline">
                                                      <input class="form-check-input" type="radio" id="idsuperiorPresentY<?php echo $i ?>" name="superiorDatas[<?php echo $i ?>][present]"value="Y"<?php if(isset($detail['superiorAllDetails'][$i]['PRESENT'])){echo $detail['superiorAllDetails'][$i]['PRESENT']=='Y'?'checked':'';}?> >
                                                      <label class="form-check-label" for="idsuperiorPresentY">
                                                      Yes
                                                      </label>
                                                   </div>
                                                   <div class="form-check-inline">
                                                      <input class="form-check-input" type="radio" id="idsuperiorPresentN<?php echo $i ?>" name="superiorDatas[<?php echo $i ?>][present]" value="N"<?php if(isset($detail['superiorAllDetails'][$i]['PRESENT'])){echo $detail['superiorAllDetails'][$i]['PRESENT']=='N'?'checked':'';}?> >
                                                      <label class="form-check-label" for="idsuperiorPresentN">
                                                      No
                                                      </label>
                                                   </div>
                                                </div>
                                                
                                             </td>
                                          </div>
                                                  <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INCIDENT_SUP_ID" attr="<?php echo $detail['superiorAllDetails'][$i]['INCIDENT_SUP_ID'];?>" attr_table = "INCIDENT_SUPERVISOR_SUPERIOR_DETAIL" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>
                                              

                                          <input class="form-control INCIDENT_SUP_ID" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['superiorAllDetails'][$i])?$detail['superiorAllDetails'][$i]['INCIDENT_SUP_ID']:"")?>" alt="<?php echo $i;?>"  name="superiorDatas[<?php echo $i ?>][INCIDENT_SUP_ID]" id="INCIDENT_SUP_ID<?php echo $i ?>" />
                                          </tr>

                                          <?php } ?>
                                       
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>





                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                              3a. Investigation Team
                              <span class="float-right">
                                 <div class="btn btn-warning btn-sm addInvestigationDet">Add</div>
                              </span>
                           </a>
                        </div>
                        <div id="section_3" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row InvestigationInfo">
                                 <table class="table table-bordered InvestigationTable">
                                   
                                       
                                          <?php  

                                           $n = (isset($detail['investigationAllDetails'])&&count($detail['investigationAllDetails']))?count($detail['investigationAllDetails']):1;
                                             for($i=0;$i<$n;$i++){ ?>
                                                 <tr id="Rowperson<?php echo $i ?>">
 
                                         <div class="col-md-3">
                                          <td>
                                             <label>Employee name <?php echo REQUIRED; ?></label>
                                             <div>
                                                <select class="form-control invesEmployeeName" alt="<?php echo $i; ?>" name="invesEmployeeInform[<?php echo $i?>][employeeInvesName]">
                                                   <option value="">Select - Emp </option>
                                                   <?php 
                                                      foreach($employeeNameDetails as $em){
                                                         ?>
                                                   <option value="<?php echo $em['EMP_AUTO_ID']?>" <?php echo (isset($detail['investigationAllDetails'][$i])&&$detail['investigationAllDetails'][$i]['EMPLOYEE_ID']==$em['EMP_AUTO_ID'])?"selected":''?>><?php echo $em['EMP_NAME']?></option>
                                                   <?php } ?>
                                                </select>
                                             </div>
                                          </td>
                                       </div>
                                       <div class="col-md-3">
                                          <td>
                                             <label>Employee Id <?php echo REQUIRED; ?></label>
                                             <div>
                                                <input type = "text" alt="<?php echo $i;?>" name= "invesEmployeeInform[<?php echo $i ?>][invesEmployeeid]" class="form-control InvesEmployeeId" id="InvesEmployeeId<?php echo $i ?>" value="<?php echo (isset($detail['investigationAllDetails'][$i])?$detail['investigationAllDetails'][$i]['EMP_ID']:"")?>" readonly>
                                             </div>
                                          </td>
                                       </div>
                                       <div class="col-md-3">
                                          <td>
                                             <label>Designation <?php echo REQUIRED; ?></label>
                                             <div>
                                                <input type = "text" alt="<?php echo $i;?>" name= "invesEmployeeInform[<?php echo $i ?>][invesDesignation]" class="form-control invesDesignation" id="invesDesignation<?php echo $i ?>" value="<?php echo (isset($detail['investigationAllDetails'][$i])?$detail['investigationAllDetails'][$i]['DESIGNATION_NAME']:"")?>" readonly>

                                                <input type = "hidden" alt="<?php echo $i;?>" name= "invesEmployeeInform[<?php echo $i ?>][invesDesignationId]" class="form-control invesDesignationId" id="invesDesignationId<?php echo $i ?>" value="<?php echo (isset($detail['investigationAllDetails'][$i])?$detail['investigationAllDetails'][$i]['DESIGNATION_ID']:"")?> " readonly>
                                             </div>
                                          </td>
                                       </div>
                                       <div class="col-md-3">
                                          <td>
                                             <label>Phone No<?php echo REQUIRED; ?></label>
                                             <div>
                                                <input type = "text" alt="<?php echo $i; ?>" name= "invesEmployeeInform[<?php echo $i ?>][empMobile]" maxlength="15" class="form-control empMobile" id="empMobile<?php echo $i ?>" value="<?php echo isset($detail['investigationAllDetails'][$i]['PHONE_NO'])?$detail['investigationAllDetails'][$i]['PHONE_NO']:''?>">
                                             </div>
                                             </td>
                                       </div>

                                             <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INC_INVESTIGATION_TEAM_ID" attr="<?php echo $detail['investigationAllDetails'][$i]['INC_INVESTIGATION_TEAM_ID'];?>" attr_table = "INCIDENT_INVESTIGATION_TEAM" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>
                                             

                                          
                                        <input class="form-control INC_INVESTIGATION_TEAM_ID" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['investigationAllDetails'][$i])?$detail['investigationAllDetails'][$i]['INC_INVESTIGATION_TEAM_ID']:"")?>" alt="<?php echo $i;?>"  name="invesEmployeeInform[<?php echo $i ?>][INC_INVESTIGATION_TEAM_ID]" id="INC_INVESTIGATION_TEAM_ID<?php echo $i ?>" >

                                     </tr>
                                        <?php } ?>
                                   
                                 </table>
                              </div>
                               <div class="col-md-3">
                                          <td>
                                             <label>Investigation summary <?php echo REQUIRED; ?></label>
                                             <div>
                                               <textarea cols="20" rows="7" style="width: 800%;" class="form-control innvesticationSum"  name="innvesticationSum" id="innvesticationSum"><?php echo isset($detail['incidentTeamSummary']['INVESTIGATION_TEAM_SUMMARY'])?$detail['incidentTeamSummary']['INVESTIGATION_TEAM_SUMMARY']:''?></textarea>
                                             </div>
                                          </td>
                                       </div>
                                    </div>
                                 </div>
                              </div>


                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           4. Who informed about the incident<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_4" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <label>Employee id <?php echo REQUIRED; ?></label>
                                    <div>
                                       <?php
                                          $data = [
                                              'name' => 'employeeId',
                                              'id' => 'employeeId',
                                              'class' => 'form-control',
                                              'value' => $employeeId,
                                              'readonly' =>'readonly'
                                          ];
                                          echo form_input($data);
                                          ?>                   
                                    </div>
                                 </div>
                                 <div class="col-md-3">
                                    <label>Name <?php echo REQUIRED; ?></label>
                                    <?php
                                       $data = [
                                       'name' => 'empName',
                                       'id' => 'empName',
                                       'class' => 'form-control',
                                       'value' => $employeeName,
                                       'readonly' =>'readonly'
                                       ];
                                       echo form_input($data);
                                       ?>
                                 </div>
                                 <div class="col-md-3">
                                    <label>Designation <?php echo REQUIRED; ?></label>
                                    <?php
                                       $data = [
                                       'name' => 'designation',
                                       'id' => 'designation',
                                       'class' => 'form-control',
                                       'value' => $designation,
                                       'readonly' =>'readonly'
                                       ];
                                       echo form_input($data);
                                       ?>
                                 </div>
                                 <div class="col-md-3">
                                    <label>Phone no <?php echo REQUIRED; ?></label>
                                    <?php
                                       $data = [
                                       'name' => 'empPhnNo',
                                       'id' => 'empPhnNo',
                                       'class' => 'form-control employeePhones',
                                       'value' => $employeephnNoo,
                                       'readonly' =>'readonly'
                                       ];
                                       echo form_input($data);
                                       ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>


                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           5. Was an authority Involved<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_5" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <label></label>
                                    <div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" id="idauthorityzY" value="Y"<?php if(isset($detail['IncidentInvestigationData']['INC_AUTHORITY_INVOLVED'])){echo $detail['IncidentInvestigationData']['INC_AUTHORITY_INVOLVED']=='Y'?'checked':'';}?> name="authorityInvol" >
                                          <label class="form-check-label" for="idauthorityzY"  >
                                          Yes
                                          </label>
                                       </div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" id="idauthorityzN" value="N"<?php if(isset($detail['IncidentInvestigationData']['INC_AUTHORITY_INVOLVED'])){echo $detail['IncidentInvestigationData']['INC_AUTHORITY_INVOLVED']=='N'?'checked':'';}?> name="authorityInvol">
                                          <label class="form-check-label" for="idauthorityzN"  >
                                          No
                                          </label>
                                       </div>
                                       <span class="error idtype1error"></span>  
                                    </div>
                                 </div>
                              </div>
                              <div class="col-md-3 authorityInvolvedHide d-none">
                                 <label></label>
                                 <div>
                                   
                                        <input class="form-control authorityInvolved" type="text"  value="<?php echo (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['AUTHORITY_INVOLVED_DETAIL']:"")?>" alt="<?php echo $i;?>"  name="authorityInvolved" id="authorityInvolved" >  
                                 </div>
                              </div>
                               
                           </div>
                        </div>
                     </div>



                     <div class="card ">
                           <div class="card-header ">
                              <a class="card-link " href="javascript:void(0)" >
                                 6. Injured Person (IP) Details (provide the details of all IPs involved)
                                 <span class="float-right">
                                    <div class="btn btn-warning btn-sm addInjuredDet">Add</div>
                                 </span>
                              </a>
                           </div>
                           <div id="section_6" class="collapse multi-collapse show" data-parent="#accordion">
                              <div class="card-body">
                                 <div class="col-md-3">
                                    <label>Are there any person(s) injured? <?php echo REQUIRED; ?></label>
                                    <div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" id="idInjuredY" name="InjuredPer" value="Y"<?php if(isset($detail['IncidentInvestigationData']['INJURED_PERSON'])){echo $detail['IncidentInvestigationData']['INJURED_PERSON']=='Y'?'checked':'';}?> >
                                          <label class="form-check-label" for="idauthorityzY">
                                          Yes
                                          </label>
                                       </div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" id="idInjuredN" name="InjuredPer" value="N"<?php if(isset($detail['IncidentInvestigationData']['INJURED_PERSON'])){echo $detail['IncidentInvestigationData']['INJURED_PERSON']=='N'?'checked':'';}?> >
                                          <label class="form-check-label" for="idauthorityzN">
                                          No
                                          </label>
                                       </div>
                                       <span class="error idtype1error"></span>  
                                    </div>
                                 </div>

                                 <div class="col-md-13 InjuredPersonHide d-none">
                                 <div class="row injuredInfo">
                                    <table class="table table-bordered injuredTable">
                                       
                                          
                                             <?php $n = (isset($detail['injuredAllDetails'])&&count($detail['injuredAllDetails']))?count($detail['injuredAllDetails']):1;
                                                for($i=0;$i<$n;$i++){   
                                                             ?> 
                                                             <tr id="RowInjures<?php echo $i ?>">
                                           <div class="col-md-3"> 
                                             <td>
                                                <label>Name <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <input type = "text" alt="<?php echo $i;?>" name= "injuredDatas[<?php echo $i ?>][injuredEmpName]" class="form-control injuredEmpName" id="injuredEmpName<?php echo $i ?>" value="<?php echo isset($detail['injuredAllDetails'][$i]['PERSON_NAME'])?$detail['injuredAllDetails'][$i]['PERSON_NAME']:''?>">
                                                </div>
                                                </td>    
                                          </div>
                                                                                                                       
                                          <div class="col-md-3">
                                             <td>
                                                <label>Sex <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <div class="form-check-inline">
                                                      <input class="form-check-input" alt="<?php echo $i;?>"  type="radio" id="idInjuredMale<?php echo $i; ?>" name="injuredDatas[<?php echo $i ?>][injuredGen]" value="M"<?php if(isset($detail['injuredAllDetails'][$i]['SEX'])){echo $detail['injuredAllDetails'][$i]['SEX']=='M'?'checked':'';}?> >
                                                      <label class="form-check-label" for="idInjuredMale">
                                                      Male
                                                      </label>
                                                   </div>
                                                   <div class="form-check-inline">
                                                      <input class="form-check-input" alt="<?php echo $i;?>" type="radio" id="idInjuredFemale<?php echo $i; ?>" name="injuredDatas[<?php echo $i ?>][injuredGen]" value="F"<?php if(isset($detail['injuredAllDetails'][$i]['SEX'])){echo $detail['injuredAllDetails'][$i]['SEX']=='F'?'checked':'';}?> >
                                                      <label class="form-check-label" for="idInjuredFemale">
                                                      Female
                                                      </label>
                                                   </div>
                                                   <span class="error idtype1error"></span>  
                                                </div>
                                             </td>
                                          </div>

                                          <div class="col-md-3">
                                             <td>
                                                <label>Age <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <input type = "text" minlength="1" alt="<?php echo $i;?>" maxlength="3"name= "injuredDatas[<?php echo $i ?>][age]" class="form-control age" id="age<?php echo $i ?>" value="<?php echo isset($detail['injuredAllDetails'][$i]['AGE'])?$detail['injuredAllDetails'][$i]['AGE']:''?>">
                                                </div>
                                             </td>
                                          </div>

                                          <div class="col-md-3">
                                             <td>
                                                <label>Job Title <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <input type = "text" alt="<?php echo $i;?>" name= "injuredDatas[<?php echo $i ?>][jobTitle]" class="form-control jobTitle" id="jobTitle<?php echo $i ?>" value="<?php echo isset($detail['injuredAllDetails'][$i]['JOB_TITLE'])?$detail['injuredAllDetails'][$i]['JOB_TITLE']:''?>">
                                                </div>
                                             </td>
                                          </div>

                                          <div class="col-md-3">
                                             <td>
                                                <label>Citizenship <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <input type = "text" alt="<?php echo $i;?>" name= "injuredDatas[<?php echo $i ?>][citizenship]" class="form-control citizenship" id="citizenship<?php echo $i ?>" value="<?php echo isset($detail['injuredAllDetails'][$i]['CITIZENSHIP'])?$detail['injuredAllDetails'][$i]['CITIZENSHIP']:''?>">
                                                </div>
                                             </td>
                                          </div>

                                          <div class="col-md-3">
                                             <td>
                                                <label>ID type</label>
                                                <div>
                                                   <select class="form-control injuredIdType" alt="<?php echo $i;?>" name="injuredDatas[<?php echo $i?>][injuredIdType]">
                                                      <option value="">Select - Idtype </option>
                                                      <option value="IC" <?php echo (isset($detail['injuredAllDetails'][$i])&&$detail['injuredAllDetails'][$i]['ID_TYPE']=="IC")?"selected":''?>>IC</option>
                                                      <option value="PASSPORT" <?php echo (isset($detail['injuredAllDetails'][$i])&&$detail['injuredAllDetails'][$i]['ID_TYPE']=="PASSPORT")?"selected":''?>>Passport</option>
                                                   </select>
                                                </div>
                                             </td>
                                          </div>

                                          <div class="col-md-3">
                                             <td>
                                                <label>IC Passport No <?php echo REQUIRED; ?></label>
                                                <div>
                                                    <input type = "text" alt="<?php echo $i;?>" name= "injuredDatas[<?php echo $i ?>][passportNo]" class="form-control passportNo" maxlength="15" id="passportNo<?php echo $i ?>" value="<?php echo isset($detail['injuredAllDetails'][$i]['IC_PASSPORT_NO'])?$detail['injuredAllDetails'][$i]['IC_PASSPORT_NO']:''?>">
                                                </div>
                                             </td>
                                          </div>

                                          <div class="col-md-3">
                                             <td>
                                                <label>Contractor/Company Name <?php echo REQUIRED; ?></label>
                                                <div> 
                                                   <input type = "text" alt="<?php echo $i;?>" name= "injuredDatas[<?php echo $i ?>][injuredCompanyName]" class="form-control injuredCompanyName" id="injuredCompanyName<?php echo $i ?>" value="<?php echo isset($detail['injuredAllDetails'][$i]['CONT_COMPANY_NAME'])?$detail['injuredAllDetails'][$i]['CONT_COMPANY_NAME']:''?>">
                                                </div>
                                             </td>
                                          </div>

                                            <div class="col-md-3">
                                             <td>
                                                <label>Injury Type <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <input type = "text" alt="<?php echo $i;?>" name= "injuredDatas[<?php echo $i ?>][InjuryType]" class="form-control InjuryType" id="InjuryType<?php echo $i ?>" value="<?php echo isset($detail['injuredAllDetails'][$i]['INJURY_TYPE'])?$detail['injuredAllDetails'][$i]['INJURY_TYPE']:''?>">
                                                </div>
                                             </td>
                                          </div>

                                          <div class="col-md-3">
                                             <td>
                                                <label>Body part effected <?php echo REQUIRED; ?></label>
                                                <div>

                                                   <select class="form-control bodyPart" alt="<?php echo $i; ?>" id="bodyPart<?php echo $i ?>" name= "injuredDatas[<?php echo $i ?>][bodyPart]">
                                                   <option value="">Select - Emp </option>
                                                   <?php 
                                                      foreach($bodyPartMainData as $bm){
                                                         ?>
                                                   <option value="<?php echo $bm['PART_ID']?>" <?php echo (isset($detail['injuredAllDetailsBody'])&&$detail['injuredAllDetailsBody'][$i]['BODY_PART_ID']==$bm['PART_ID'])?"selected":''?>><?php echo $bm['MAIN_BODY_PART_NAME']?></option>
                                                   <?php } ?>
                                                </select>


                                                </div>
                                            </td>
                                          </div>  

<!--                                         <div class="col-md-3">
                                             <td class= "SubBody d-none">
                                                <label></label>
                                                <div>

                                                   <select class="form-control SubbodyPart" alt="<?php echo $i; ?>" id="SubbodyPart<?php echo $i ?>" name= "injuredDatas[<?php echo $i ?>][SubbodyPart]">
                                                   <option value="">Select -Sub -Part </option>
                                                </select>


                                                </div>
                                            </td>
                                        </div> -->

                                        <div class="col-md-3">
                                             <td class= "ImageHide d-none">
                                                <div>
                                                  <img id="partsImg<?php echo $i ?>" src="">
                                                </div>
                                            </td>
                                        </div> 
                                        


                                          <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INC_INVEST_INJURED_PERSON_INFO_ID" attr="<?php echo $detail['injuredAllDetails'][$i]['INC_INVEST_INJURED_PERSON_INFO_ID'];?>" attr_table = "INCIDENT_INVEST_INJURED_PERSON_INFO" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>

                                            </div>
                                             <input class="form-control  INC_INVEST_INJURED_PERSON_INFO_ID" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['injuredAllDetails'][$i])?$detail['injuredAllDetails'][$i]['INC_INVEST_INJURED_PERSON_INFO_ID']:"")?>" alt="<?php echo $i;?>"  name="injuredDatas[<?php echo $i ?>][INC_INVEST_INJURED_PERSON_INFO_ID]" id="INC_INVEST_INJURED_PERSON_INFO_ID<?php echo $i ?>" >
                                              </tr>
                                          <?php } ?>
                                
                                
                                 </table>
                              </div>
                          </div>
                           </div>
                       </div>
                   </div>



                      <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           7. Competency Records<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_7" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row"> 
                                 <div class="col-md-3">
                                    <?php
                                       $data = array(
                                           'name' => 'description',
                                           'id' => 'description',
                                           'class' => 'form-control',
                                           'rows' => '2',
                                           'cols' => '40',
                                           'style' => 'width:418%',
                                           'value' => $descriptionForCompentency,
                                         );
                                       echo form_textarea($data);
                                       ?> 
                                   
                                  
                                 </div>
                                
                              </div>
                           </div>
                        </div>
                     </div>



                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           8. Asset Details (Provide the details of all assets involved)<span class="float-right">
                                    <div class="btn btn-warning btn-sm addAssetDet">Add</div>
                                 </span>
                           </a>
                        </div>
                        <div id="section_8" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <label></label>
                                    <div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" id="idassetDetailsY" name="assetDetails" value="Y"<?php if(isset($detail['injuredAssetStatus']['ASSET_DETAIL_STATUS'])){echo $detail['injuredAssetStatus']['ASSET_DETAIL_STATUS']=='Y'?'checked':'';}?> >
                                          <label class="form-check-label" for="idassetDetailsY">
                                          Yes
                                          </label>
                                       </div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="radio"  id="idassetDetailsN" name="assetDetails" value="N"<?php if(isset($detail['injuredAssetStatus']['ASSET_DETAIL_STATUS'])){echo $detail['injuredAssetStatus']['ASSET_DETAIL_STATUS']=='N'?'checked':'';}?>>
                                          <label class="form-check-label" for="idassetDetailsY">
                                          No
                                          </label>
                                       </div>
                                       <span class="error idtype1error"></span>  
                                    </div>
                                 </div>

                                  <div class="col-md-13 AssetDetailsHide d-none">
                                 <div class="row AssetInfo">
                                    <table class="table table-bordered AssetTable">
                                       
                                          
                                             <?php $n = (isset($detail['AssetAllDetails'])&&count($detail['AssetAllDetails']))?count($detail['AssetAllDetails']):1;
                                                for($i=0;$i<$n;$i++){   
                                                             ?> 
                                                             <tr id="RowAsset<?php echo $i ?>">
                                           <div class="col-md-3"> 
                                             <td>
                                                <label>Description <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <textarea cols="5" rows="2" class="form-control"  name="assetDatas[<?php echo $i ?>][assetDescription]" id="assetDescription<?php echo $i ?>"><?php echo isset($detail['AssetAllDetails'][$i]['DESCRIPTION'])?$detail['AssetAllDetails'][$i]['DESCRIPTION']:''?></textarea>
                                                </div>
                                                </td>    
                                          </div>

                                          <div class="col-md-3"> 
                                             <td>
                                                <label>Name of Operator/ Driver /Vessel Master <?php echo REQUIRED; ?></label>
                                                <div>
                                                  <input type = "text" alt="<?php echo $i;?>" name= "assetDatas[<?php echo $i ?>][assetNameOfOperator]" class="form-control assetNameOfOperator" id="assetNameOfOperator<?php echo $i ?>" value="<?php echo isset($detail['AssetAllDetails'][$i]['NAME_OF_OPERATOR_DRIVER_MASTER'])?$detail['AssetAllDetails'][$i]['NAME_OF_OPERATOR_DRIVER_MASTER']:''?>">
                                                </div>
                                                </td>    
                                          </div>

                                          <div class="col-md-3"> 
                                             <td>
                                                <label>Phone No <?php echo REQUIRED; ?></label>
                                                <div>
                                                  <input type = "text" alt="<?php echo $i;?>"  maximum="16" minimum ="16"  name= "assetDatas[<?php echo $i ?>][assetPhone]" maxlength="15" class="form-control assetPhone" id="assetPhone<?php echo $i ?>" value="<?php echo isset($detail['AssetAllDetails'][$i]['PHONE_NO'])?$detail['AssetAllDetails'][$i]['PHONE_NO']:''?>">
                                                </div>
                                                </td>    
                                          </div>

                                          <div class="col-md-3"> 
                                             <td>
                                                <label>Owner/Company Name <?php echo REQUIRED; ?></label>
                                                <div>
                                                  <input type = "text" alt="<?php echo $i;?>" name= "assetDatas[<?php echo $i ?>][assetOwner]" class="form-control assetOwner" id="assetOwner<?php echo $i ?>" value="<?php echo isset($detail['AssetAllDetails'][$i]['OWNER_COMP_NAME'])?$detail['AssetAllDetails'][$i]['OWNER_COMP_NAME']:''?>">
                                                </div>
                                                </td>    
                                          </div>

                                          <div class="col-md-3"> 
                                             <td>
                                                <label>Plate No <?php echo REQUIRED; ?></label>
                                                <div>
                                                  <input type = "text" alt="<?php echo $i;?>"  name= "assetDatas[<?php echo $i ?>][assetPlate]" class="form-control assetPlate" id="assetPlate<?php echo $i ?>" value="<?php echo isset($detail['AssetAllDetails'][$i]['PLATE_NO'])?$detail['AssetAllDetails'][$i]['PLATE_NO']:''?>">
                                                </div>
                                                </td>    
                                          </div>

                                            <div class="col-md-3"> 
                                             <td>
                                                <label>Estimated Cost of Damage <?php echo REQUIRED; ?></label>
                                                <div>
                                                  <input type = "text" alt="<?php echo $i;?>" name= "assetDatas[<?php echo $i ?>][assetEstimate]" class="form-control assetEstimate" id="assetEstimate<?php echo $i ?>" value="<?php echo isset($detail['AssetAllDetails'][$i]['EST_COST_OF_DAMAGE'])?$detail['AssetAllDetails'][$i]['EST_COST_OF_DAMAGE']:''?>">
                                                </div>
                                                </td>    
                                          </div>

                                           <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INC_ASSET_DETAIL_ID" attr="<?php echo $detail['AssetAllDetails'][$i]['INC_ASSET_DETAIL_ID'];?>" attr_table = "INCIDENT_INVEST_ASSET_DETAIL" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>
                                             

                                           

                                           <input class="form-control INC_ASSET_DETAIL_ID" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['AssetAllDetails'][$i])?$detail['AssetAllDetails'][$i]['INC_ASSET_DETAIL_ID']:"")?>" alt="<?php echo $i;?>"  name="assetDatas[<?php echo $i ?>][INC_ASSET_DETAIL_ID]" id="INC_ASSET_DETAIL_ID<?php echo $i ?>" />

                                           </tr>

                                            <?php } ?>
                                          </table>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>
                  </div>



                   <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                              9. Persons Interviewed
                              <span class="float-right">
                                 <div class="btn btn-warning btn-sm addPersonInter">Add</div>
                              </span>
                           </a>
                        </div>
                        <div id="section_9" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row personInfo">
                                 <table class="table table-bordered personInterTable">
                                    
                                          <?php $n = (isset($detail['personInterviewd'])&&count($detail['personInterviewd']))?count($detail['personInterviewd']):1;
                                             for($i=0;$i<$n;$i++){   
                                                          ?>  
                                                          <tr id="RowInterView<?php echo $i ?>">
                                           <div class="col-md-3">
                                          <td>
                                             <label>Employee id <?php echo REQUIRED; ?></label>
                                             <div>
                                                <input type = "text" alt="<?php echo $i;?>" name= "personDatas[<?php echo $i ?>][perEmployeeId]" class="form-control personEmpIds" id="personEmpIds<?php echo $i ?>" value="<?php echo isset($detail['personInterviewd'][$i]['EMP_ID'])?$detail['personInterviewd'][$i]['EMP_ID']:''?>">
                                             </div>
                                             </td>
                                       </div>
                                                                                                                          
                                       <div class="col-md-3">
                                          <td>
                                             <label>Name <?php echo REQUIRED; ?></label>
                                             <div>
                                                <input type = "text" name= "personDatas[<?php echo $i ?>][perEmployeeName]" class="form-control personName" id="personName<?php echo $i ?>" value="<?php echo isset($detail['personInterviewd'][$i]['EMP_NAME'])?$detail['personInterviewd'][$i]['EMP_NAME']:''?>">
                                             </div>
                                              </td>
                                       </div>
                                      
                                       <div class="col-md-3">
                                          <td>
                                             <label>Job Title <?php echo REQUIRED; ?></label>
                                             <div>
                                                <input type = "text" name= "personDatas[<?php echo $i ?>][personJobTitle]" class="form-control perJobTitle" id="perJobTitle<?php echo $i ?>" value="<?php echo isset($detail['personInterviewd'][$i]['JOB_TITLE'])?$detail['personInterviewd'][$i]['JOB_TITLE']:''?>">
                                             </div>
                                          </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label>Phone <?php echo REQUIRED; ?></label>
                                             <div>
                                                <input type = "text" name= "personDatas[<?php echo $i ?>][personMobile]" class="form-control perMobile" id="perMobile<?php echo $i ?>" value="<?php echo isset($detail['personInterviewd'][$i]['PHONE'])?$detail['personInterviewd'][$i]['PHONE']:''?>">
                                             </div>
                                         
                                           </td>
                                       </div>

                                                  <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INVEST_INTERVIEWED_DETAIL_ID" attr="<?php echo $detail['personInterviewd'][$i]['INVEST_INTERVIEWED_DETAIL_ID'];?>" attr_table = "INCIDENT_INVEST_INTERVIEWED_DETAIL" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>
                                              

                                          <input class="form-control INVEST_INTERVIEWED_DETAIL_ID" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['personInterviewd'][$i])?$detail['personInterviewd'][$i]['INVEST_INTERVIEWED_DETAIL_ID']:"")?>" alt="<?php echo $i;?>"  name="personDatas[<?php echo $i ?>][INVEST_INTERVIEWED_DETAIL_ID]" id="INVEST_INTERVIEWED_DETAIL_ID<?php echo $i ?>" />
                                          </tr>





                                       </tr>

                                        <?php } ?>
                                    
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>



                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                              10. Circumstances
                              <span class="float-right">
                                 <div class="btn btn-warning btn-sm addCircumstance">Add</div>
                              </span>
                           </a>
                        </div>
                        <div id="section_9" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row circumstanceInfo">
                                 <table class="table table-bordered circumstanceTable">
                                          <?php
                                         // echo 'Mahi<pre>';print_r($detail['circumstanceDetails'][0]['CIRCUMSTANCE_DESC']);exit;

                                                       $j = 1;                                                             

                                           $n = (isset($detail['circumstanceDetails'])&&count($detail['circumstanceDetails']))?count($detail['circumstanceDetails']):1;
                                             for($i=0;$i<$n;$i++){ 
                                                if($i == 0){ ?>


                                                <tr id="RowCircumstance<?php echo $i ?>">
                                           <div class="col-md-3">
                                               <td></td>
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrOne"  name="circumstanceDatas[<?php echo $i ?>][circumDescrOne]" id="circumDescrOne<?php echo $i ?>">
                                                  <?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC']:''?>
                                               </textarea>
                                                

                                              
                                             </div>
                                             </td>
                                           </div>
                                      

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-right" style="font-size: 2em;"></i>
                                             </div>
                                             </td> 
                                       </div>
                                                                                                                          
                                      <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrTwo" name="circumstanceDatas[<?php echo $i ?>][circumDescrTwo]" id="circumDescrTwo<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_TWO'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_TWO']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-right" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>
                                      
                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrThree"  name="circumstanceDatas[<?php echo $i ?>][circumDescrThree]" id="circumDescrThree<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_THREE'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_THREE']:''?></textarea>
                                               
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-right" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>

                                        <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrFour"  name="circumstanceDatas[<?php echo $i ?>][circumDescrFour]" id="circumDescrFour<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FOUR'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FOUR']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-right" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>

                                        <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrFive"  name="circumstanceDatas[<?php echo $i ?>][circumDescrFive]" id="circumDescrFive<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FIVE'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FIVE']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-down" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>


                                                <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INC_CIRCUMSTANCE_INFO" attr="<?php echo $detail['circumstanceDetails'][$i]['INC_CIRCUMSTANCE_INFO'];?>" attr_table = "INCIDENT_CIRCUMSTANCE_INFO" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>

                                       <input class="form-control COUNT_COLUMN"  type="hidden"  value="<?php echo $j ?>" alt="<?php echo $i;?>"  name="circumstanceDatas[<?php echo $i ?>][COUNT_COLUMN]" id="COUNT_COLUMN<?php echo $i ?>" />


                                          <input class="form-control INC_CIRCUMSTANCE_INFO" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['circumstanceDetails'][$i])?$detail['circumstanceDetails'][$i]['INC_CIRCUMSTANCE_INFO']:"")?>" alt="<?php echo $i;?>"  name="circumstanceDatas[<?php echo $i ?>][INC_CIRCUMSTANCE_INFO]" id="INC_CIRCUMSTANCE_INFO<?php echo $i ?>" />

                                               <?php $symbolsArrow = $detail['circumstanceDetails'][$i]['COUNT_COLUMN'];
                                               } else if ( $i % 2 == 0) {
                                              
                                             //for($j=1;$j<$n;$j++){                                                             ?>  
                                                          <tr id="RowCircumstance<?php echo $i ?>">
                                                              
                                           <div class="col-md-3">
                                               <td><i class="fas fa-arrow-right" style="font-size: 2em;"></i></td>
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrOne"  name="circumstanceDatas[<?php echo $i ?>][circumDescrOne]" id="circumDescrOne<?php echo $i ?>">
                                                  <?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC']:''?>
                                               </textarea>

                                              
                                             </div>
                                             </td>
                                       </div>

                                        <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-right" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>
                                                                                                                          
                                      <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrTwo"  name="circumstanceDatas[<?php echo $i ?>][circumDescrTwo]" id="circumDescrTwo<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_TWO'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_TWO']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-right" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>
                                      
                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrThree" name="circumstanceDatas[<?php echo $i ?>][circumDescrThree]" id="circumDescrThree<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_THREE'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_THREE']:''?></textarea>
                                               
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-right" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>

                                        <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrFour" name="circumstanceDatas[<?php echo $i ?>][circumDescrFour]" id="circumDescrFour<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FOUR'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FOUR']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-right" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>

                                        <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrFive" name="circumstanceDatas[<?php echo $i ?>][circumDescrFive]" id="circumDescrFive<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FIVE'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FIVE']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-down" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>

                                                <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INC_CIRCUMSTANCE_INFO" attr="<?php echo $detail['circumstanceDetails'][$i]['INC_CIRCUMSTANCE_INFO'];?>" attr_table = "INCIDENT_CIRCUMSTANCE_INFO" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>

                                         <input class="form-control COUNT_COLUMN"  type="hidden"  value="<?php echo $j ?>" alt="<?php echo $i;?>"  name="circumstanceDatas[<?php echo $i ?>][COUNT_COLUMN]" id="COUNT_COLUMN<?php echo $i ?>" />
                                              

                                          <input class="form-control INC_CIRCUMSTANCE_INFO" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['circumstanceDetails'][$i])?$detail['circumstanceDetails'][$i]['INC_CIRCUMSTANCE_INFO']:"")?>" alt="<?php echo $i;?>"  name="circumstanceDatas[<?php echo $i ?>][INC_CIRCUMSTANCE_INFO]" id="INC_CIRCUMSTANCE_INFO<?php echo $i ?>" />



                                        <?php } else{ ?>
                                          <tr id="RowCircumstance<?php echo $i ?>">
                                           <div class="col-md-3">
                                               <td><i class="fas fa-arrow-down" style="font-size: 2em;"></i></td>
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrOne"  name="circumstanceDatas[<?php echo $i ?>][circumDescrOne]" id="circumDescrOne<?php echo $i ?>">
                                                  <?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC']:''?>
                                               </textarea>

                                              
                                             </div>
                                             </td>
                                       </div>

                                        <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-left" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>
                                                                                                                          
                                      <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrTwo" name="circumstanceDatas[<?php echo $i ?>][circumDescrTwo]" id="circumDescrTwo<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_TWO'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_TWO']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-left" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>
                                      
                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrThree" name="circumstanceDatas[<?php echo $i ?>][circumDescrThree]" id="circumDescrThree<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_THREE'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_THREE']:''?></textarea>
                                               
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-left" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>

                                        <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrFour" name="circumstanceDatas[<?php echo $i ?>][circumDescrFour]" id="circumDescrFour<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FOUR'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FOUR']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-left" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>

                                        <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control circumDescrFive"   name="circumstanceDatas[<?php echo $i ?>][circumDescrFive]" id="circumDescrFive<?php echo $i ?>"><?php echo isset($detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FIVE'])?$detail['circumstanceDetails'][$i]['CIRCUMSTANCE_DESC_FIVE']:''?></textarea>
                                              
                                             </div>
                                             </td>
                                       </div>

                                       <div class="col-md-3">
                                          <td>
                                             <label></label>
                                             <div>
                                             <i class="fas fa-arrow-left" style="font-size: 2em;"></i>
                                             </div>
                                             </td>
                                       </div>


                                                <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INC_CIRCUMSTANCE_INFO" attr="<?php echo $detail['circumstanceDetails'][$i]['INC_CIRCUMSTANCE_INFO'];?>" attr_table = "INCIDENT_CIRCUMSTANCE_INFO" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>

                                       <input class="form-control COUNT_COLUMN"  type="hidden"  value="<?php echo $j ?>" alt="<?php echo $i;?>"  name="circumstanceDatas[<?php echo $i ?>][COUNT_COLUMN]" id="COUNT_COLUMN<?php echo $i ?>" />

                                              

                                          <input class="form-control INC_CIRCUMSTANCE_INFO" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['circumstanceDetails'][$i])?$detail['circumstanceDetails'][$i]['INC_CIRCUMSTANCE_INFO']:"")?>" alt="<?php echo $i;?>"  name="circumstanceDatas[<?php echo $i ?>][INC_CIRCUMSTANCE_INFO]" id="INC_CIRCUMSTANCE_INFO<?php echo $i ?>" />

                                          

                                     <?php   } }   $j++;
                                       // } ?>
                                    </tr>
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>


                      <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           11. Immediate Causes<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_11" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <?php
                                       $data = array(
                                           'name' => 'immuediateCause',
                                           'id' => 'immuediateCause',
                                           'class' => 'form-control',
                                           'rows' => '3',
                                           'cols' => '40',
                                           'style' => 'width:418%',
                                           'value' => $ImmediateCauseDescrp,
                                         );
                                       echo form_textarea($data);
                                       ?> 
                                 </div>
                                 
                              </div>
                           </div>
                        </div>
                     </div>
 

                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           12. Possible Root Causes<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_12" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <?php
                                       $data = array(
                                           'name' => 'possibleCause',
                                           'id' => 'possibleCause',
                                           'class' => 'form-control',
                                           'rows' => '3',
                                           'cols' => '40',
                                           'style' => 'width:418%',
                                           'value' => $RootCauseOfSummary,
                                         );
                                       echo form_textarea($data);
                                       ?> 
                                 </div>
                                
                              </div>
                           </div>
                        </div>
                     </div> 



                       <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           13. Contributing Causal Factors<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_13" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <?php
                                       $data = array(
                                           'name' => 'contributingCause',
                                           'id' => 'contributingCause',
                                           'class' => 'form-control',
                                           'rows' => '3',
                                           'cols' => '40',
                                           'style' => 'width:418%',
                                           'value' => $ContributingSummary,
                                         );
                                       echo form_textarea($data);
                                       ?> 
                                 </div>
                                
                              </div>
                           </div>
                        </div>
                     </div> 


                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           14. Root cause analysis<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_14" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <?php if(($detail['rootUpload']['FILE_NAME'] !='')){?> <a target="_blank" class="existing_file" href="<?php echo base_url().$detail['rootUpload']['FILE_PATH'].'/'.$detail['rootUpload']['FILE_NAME']?>"><i class="fa fa-eye"></i>&nbsp;View File</a>&nbsp;&nbsp;
                                                    <a href="javascript:;" class="remove1"><i class="fa fa-remove"></i>&nbsp;Remove File</a><br><?php }

                                                    if(isset($detail['rootUpload']['FILE_PATH'])){ ?>
                                    <div>
                                       <input type="file" name="userfile" id="rootCause" class="form-control" />
                                       <span class="rootCauseAnly"></span>
                                       <span class="error idtype1error"></span>  
                                    </div>
                                       
<!--                                          <div>
							    <div class="fileinput fileinput-new" data-provides="fileinput">
								<div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"><img src="<?php echo base_url().$detail['rootUpload']['FILE_PATH'].'/'.$detail['rootUpload']['FILE_NAME']?>" /></div>
                                                                <input type="file" name="userfile" id="rootCause" class="form-control initialfilerequire" />
							    </div>
                                                            <span class="rootCauseAnly"></span>
							    <span class="error idtype1error"></span>
							</div>-->

                                 <?php } else{ ?>
                                              <div>
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
    							<div class="fileinput-preview img-thumbnail" data-trigger="fileinput" style="width: 200px; height: 150px;"><img src="http://www.placehold.it/230x140/EFEFEF/AAAAAA&text=no+image" /></div>
    							<div>
    							    <span class="btn-file">
    								<span class=" btn btn-sm btn-primary fileinput-new initialfilerequire">Select image</span>
    								<span class="btn btn-sm btn-warning fileinput-exists">Change</span>
    								<input type="file" name="userfile" id="rootCause" class="initialfilerequire">
    							    </span>
    							    <a href="#" class="btn btn-sm btn-danger fileinput-exists" data-dismiss="fileinput">Remove</a>
    							</div>
    						    </div>
                                                           <span class="rootCauseAnly"></span>
							   <span class="error idtype1error"></span>
							</div>
                                    

                               <?php }  ?>

                                 </div>

                                 <input type="hidden" class="FILE_NAME" name="FILE_NAME" value="<?php echo isset($detail['rootUpload']['FILE_NAME'])?$detail['rootUpload']['FILE_NAME']:''?>">
                                 <input type="hidden" class="FILE_PATH" name="FILE_PATH" value="<?php echo isset($detail['rootUpload']['FILE_PATH'])?$detail['rootUpload']['FILE_PATH']:''?>">
                                 <input type="hidden" name="FILE_SIZE" value="<?php echo isset($detail['rootUpload']['FILE_SIZE'])?$detail['rootUpload']['FILE_SIZE']:''?>">
                                  <input type="hidden" name="FILE_EXT" value="<?php echo isset($detail['rootUpload']['FILE_EXT'])?$detail['rootUpload']['FILE_EXT']:''?>">



                                 <input class="form-control INVEST_ATTACHMENT_IDD" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['rootUpload'])?$detail['rootUpload']['INVEST_ATTACHMENT_ID']:"")?>" alt="<?php echo $i;?>"  name="INVEST_ATTACHMENT_IDD" id="INVEST_ATTACHMENT_IDD<?php echo $i ?>" />
                              </div>
                           </div>
                        </div>
                     </div>


                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           15. Was the Hazard/Risk Identified ?<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_15" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <label></label>
                                    <div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" value="Y"<?php if(isset($detail['IncidentInvestigationData']['HAZARD_RISK_IDENTIFY'])){echo $detail['IncidentInvestigationData']['HAZARD_RISK_IDENTIFY']=='Y'?'checked':'';}?> id="idhazardIdentyY" name="hazardRisk" >
                                          <label class="form-check-label" for="idhazardIdentyY">
                                          Yes
                                          </label>
                                       </div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input" type="radio" value="N"<?php if(isset($detail['IncidentInvestigationData']['HAZARD_RISK_IDENTIFY'])){echo $detail['IncidentInvestigationData']['HAZARD_RISK_IDENTIFY']=='N'?'checked':'';}?> id="idhazardIdentyN" name="hazardRisk">
                                          <label class="form-check-label" for="idhazardIdentyN">
                                          No
                                          </label>
                                       </div>
                                       <span class="error idtype1error"></span>  
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>






                      <div class="card ">
                           <div class="card-header ">
                              <a class="card-link " href="javascript:void(0)" >
                                 16. Action Plan (All action to be transferred to “Incident/Accident Tracking and Recording Register”
                                 <span class="float-right">
                                    <div class="btn btn-warning btn-sm addActionPlanDet">Add</div>
                                    <div class="btn btn-warning btn-sm AtarPageInsert">Report to ATAR</div>
                                 </span>
                              </a>
                           </div>
                           <div id="section_16" class="collapse multi-collapse show" data-parent="#accordion">
                              <div class="card-body">
                                 <div class="row ActivePlanInfo">
                                    <table class="table table-bordered ActivePlanTable">
                                      
                                         
                                             <?php $n = (isset($detail['activePlanAllDetails'])&&count($detail['activePlanAllDetails']))?count($detail['activePlanAllDetails']):1;
                                                for($i=0;$i<$n;$i++){   
                                                             ?>  
                                                              <tr id="RowActionPlan<?php echo $i ?>">
                                            <div class="col-md-3">                
                                             <td>
                                                <label>Corrective / Preventive <?php echo REQUIRED; ?></label>
                                                <div>
                                                   <textarea cols="5" rows="2" class="form-control"  name="activePlanDatas[<?php echo $i ?>][activePreventive]" id="activePreventive<?php echo $i ?>"><?php echo isset($detail['activePlanAllDetails'][$i]['CA_PA_DESC'])?$detail['activePlanAllDetails'][$i]['CA_PA_DESC']:''?></textarea>
                                                </div>
                                                 </td>   
                                          </div>
                                                                                                                       
                                          <div class="col-md-3">
                                             <td>
                                                <label>Responsibility (by whom?) <?php echo REQUIRED; ?></label>
                                                <div>
                                                <select class="form-control activeResponName" alt="<?php echo $i; ?>" name="activePlanDatas[<?php echo $i?>][activeResponName]">
                                                   <option value="">Select - Emp </option>
                                                   <?php 
                                                      foreach($employeeNameDetails as $em){
                                                         ?>
                                                   <option value="<?php echo $em['EMP_AUTO_ID']?>" <?php echo (isset($detail['activePlanAllDetails'][$i])&&$detail['activePlanAllDetails'][$i]['RESPOSIBILITY_ID']==$em['EMP_AUTO_ID'])?"selected":''?>><?php echo $em['EMP_NAME']?></option>
                                                   <?php } ?>
                                                </select>
                                                </div>
                                                </td>
                                          </div>
                                         
                                          <div class="col-md-3">
                                             <td>
                                                <label>Date by when <?php echo REQUIRED; ?></label>
                                                <input type="text" name="activePlanDatas[<?php echo $i ?>][activeDate]" class="form-control datepick" value="<?php if((isset($detail['activePlanAllDetails'][$i]['DATE_BY_WHEN']))&& (($detail['activePlanAllDetails'][$i]['DATE_BY_WHEN']!=0000-00-00))){echo (isset($detail['activePlanAllDetails'][$i]))?date('d-m-Y',strtotime($detail['activePlanAllDetails'][$i]['DATE_BY_WHEN'])):"";}?>" autocomplete="off"/>
                                             </td>
                                          </div>

                                               <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "ACTION_PLAN_ID" attr="<?php echo $detail['activePlanAllDetails'][$i]['ACTION_PLAN_ID'];?>" attr_table = "INCIDENT_ACTION_PLAN" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>
                                              

                                          <input class="form-control ACTION_PLAN_ID" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['activePlanAllDetails'][$i])?$detail['activePlanAllDetails'][$i]['ACTION_PLAN_ID']:"")?>" alt="<?php echo $i;?>"  name="activePlanDatas[<?php echo $i ?>][ACTION_PLAN_ID]" id="ACTION_PLAN_ID<?php echo $i ?>" />

                                            </tr>
                                          <?php } ?>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>


                        <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                              17. Attachments (Witness statement, training record, photo/sketch, division report etc)
                              <span class="float-right">
                                 <div class="btn btn-warning btn-sm addAttachDetails">Add</div>
                              </span>
                           </a>
                        </div>
                        <div id="section_17" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row AttachInfo">
                                 <table class="table table-bordered AttachTable">
                                   
                                          <?php $n = (isset($detail['attachAllDetail'])&&count($detail['attachAllDetail']))?count($detail['attachAllDetail']):1;
                                             for($i=0;$i<$n;$i++){   
                                                          ?>  
                                                           <tr id="RowAttach<?php echo $i ?>">
                                           <div class="col-md-3">
                                          <td>
                                             <label>Upload <?php echo REQUIRED; ?></label>
                                             <?php if(($detail['attachAllDetail'][$i]['FILE_NAME'] !='')){?> <a target="_blank" class="existing_file" href="<?php echo base_url().$detail['attachAllDetail'][$i]['FILE_PATH'].'/'.$detail['attachAllDetail'][$i]['FILE_NAME']?>"><i class="fa fa-eye"></i>&nbsp;View File</a>&nbsp;&nbsp;
                                                    <a href="javascript:;" class="remove"><i class="fa fa-remove"></i>&nbsp;Remove File</a><br><?php }

                                                    if(isset($detail['attachAllDetail'][$i]['FILE_PATH'])){?>

                                             <div>
                                                <input type="file" <?php echo isset($detail['attachAllDetail'][$i]['uploadFile']);?> name="AttachDatas[<?php echo $i ?>][uploadFile]" id="uploadFile<?php echo $i ?>" class="form-control uploadFile" />
                                       <span class="AttachedDetal"></span>
                                       <span class="error idtype1error"></span>  

                                             </div>
                                          <?php } 
                                          else{ ?>
                                               <div>
                                                <input type="file" required="required" <?php echo isset($detail['attachAllDetail'][$i]['uploadFile']);?> name="AttachDatas[<?php echo $i ?>][uploadFile]" id="uploadFile<?php echo $i ?>" class="form-control uploadFile" />
                                       <span class="AttachedDetal"></span>
                                       <span class="error idtype1error"></span>  
                                           
                                     <?php  } ?>

                                                <input type="hidden" class="FILE_NAME" name="AttachDatas[<?php echo $i?>][FILE_NAME]" value="<?php echo isset($detail['attachAllDetail'][$i]['FILE_NAME'])?$detail['attachAllDetail'][$i]['FILE_NAME']:''?>">
                                                 <input type="hidden" class="FILE_PATH" name="AttachDatas[<?php echo $i?>][FILE_PATH]" value="<?php echo isset($detail['attachAllDetail'][$i]['FILE_PATH'])?$detail['attachAllDetail'][$i]['FILE_PATH']:''?>">
                                                 <input type="hidden" name="AttachDatas[<?php echo $i?>][FILE_SIZE]" value="<?php echo isset($detail['attachAllDetail'][$i]['FILE_SIZE'])?$detail['attachAllDetail'][$i]['FILE_SIZE']:''?>">
                                                 <input type="hidden" name="AttachDatas[<?php echo $i?>][FILE_EXT]" value="<?php echo isset($detail['attachAllDetail'][$i]['FILE_EXT'])?$detail['attachAllDetail'][$i]['FILE_EXT']:''?>">

                                             </td>
                                        
                                            </div>
                                                                                                                          
                                       <div class="col-md-3">
                                          <td>
                                             <label>Description <?php echo REQUIRED; ?></label>
                                             <div>
                                               <textarea cols="5" rows="2" class="form-control"  name="AttachDatas[<?php echo $i ?>][attachDescription]" id="attachDescription<?php echo $i ?>"><?php echo isset($detail['attachAllDetail'][$i]['DESCRIPTION'])?$detail['attachAllDetail'][$i]['DESCRIPTION']:''?></textarea>
                                             </div>
                                           </td>
                                       </div>

                                       <?php 
                                                  if($i==0){ ?>
                                                     
                                               <div class="col-md-3">
                                                  <td><?php echo "  -  " ; ?></td>
                                              
                                               </div>
                                              
                                                <?php  }else{?>
                                              
                                               <div class="col-md-3">
                                                <td> <button type="button" class="fa fa-trash delete" alt="<?php echo $i ?>" attr_tblid = "INVEST_ATTACHMENT_ID" attr="<?php echo $detail['attachAllDetail'][$i]['INVEST_ATTACHMENT_ID'];?>" attr_table = "INCIDENT_INVEST_ATTACHMENT" id="delete" title="Delete file"></button>
                                               </td>
                                               </div>
                                             
                                          <?php }  ?>
                                              

                                          <input class="form-control INVEST_ATTACHMENT_ID" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['attachAllDetail'][$i])?$detail['attachAllDetail'][$i]['INVEST_ATTACHMENT_ID']:"")?>" alt="<?php echo $i;?>"  name="AttachDatas[<?php echo $i ?>][INVEST_ATTACHMENT_ID]" id="INVEST_ATTACHMENT_ID<?php echo $i ?>" />
                                           </tr>
                                        <?php } ?>
                                 
                                 </table>
                              </div>
                           </div>
                        </div>
                     </div>

                      <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           18. This accident is avoidable?<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_18" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <label></label>
                                    <div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input accidentAvoid" type="radio" id="idaccidentAvoidY" value="Y"<?php if(isset($detail['IncidentInvestigationData']['ACCITENT_AVOIDABLE'])){echo $detail['IncidentInvestigationData']['ACCITENT_AVOIDABLE']=='Y'?'checked':'';}?> name="accidentAvoidab" >
                                          <label class="form-check-label" for="idaccidentAvoidY">
                                          Yes
                                          </label>
                                       </div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input accidentAvoid" type="radio" id="idaccidentAvoidN" value="N"<?php if(isset($detail['IncidentInvestigationData']['ACCITENT_AVOIDABLE'])){echo $detail['IncidentInvestigationData']['ACCITENT_AVOIDABLE']=='N'?'checked':'';}?> name="accidentAvoidab">
                                          <label class="form-check-label" for="idaccidentAvoidN">
                                          No
                                          </label>
                                       </div>
                                       <span class="error idtype1error"></span>  
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>


                     <div class="card ">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           19. Proposed Action/Recommendation<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_19" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                    <?php
                                       $data = array(
                                           'name' => 'recommendation',
                                           'id' => 'recommendation',
                                           'class' => 'form-control',
                                           'rows' => '3',
                                           'cols' => '40',
                                           'style' => 'width:418%',
                                           'value' => $RecomendationSummary,
                                         );
                                       echo form_textarea($data);
                                       ?> 
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div> 

                     <input class="form-control INCIDENT_INVESTIGATION_ID" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['INCIDENT_INVESTIGATION_ID']:"")?>" alt="<?php echo $i;?>"  name="INCIDENT_INVESTIGATION_ID" id="INCIDENT_INVESTIGATION_ID" />

                     <input class="form-control SUMBIT_PROCESS" type="hidden"  value="" name="SUMBIT_PROCESS" id="SUMBIT_PROCESS" />


                      <div class="col-md-offset-5 col-md-9">
                        <button type="submit" id="save" attr_sub = "1" class="btn btn-info">Submit</button>
                        <button type="button" id="saved" attr_drft= "0" class="btn btn-info">Save Draft</button>
                     </div>
                     <?php echo form_close(); ?>
                     <div class="row headingStylss d-none">
                        <div class="col-md-12">
                           <h4><?php echo 'Workflow and Approval process'; ?></h4>
                        </div>
                     </div>
                      <?php
                           $action = (isset($id) && $id != "") ? 'incident/investSaveReview/' . $id : 'incident/investSaveReview';
                           $attr = [
                               'class' => 'form-horizontal',
                               'id' => 'investformReview',
                               'autocomplete' => 'off'
                           ];
                           echo form_open_multipart($action, $attr);
                           ?>
                      <div class="card  reviewed d-none">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           Reviewed By<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_20" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-5  ">
                                    <label>User Name</label>
                                    <div>
                                   <?php
                                             $data = [
                                                 'name' => 'RevuserName',
                                                 'id' => 'RevuserName',
                                                 'class' => 'form-control',
                                                 'value' => $userName,
                                                  'readonly' => 'readonly'
                                             ];
                                             echo form_input($data);
                                             ?>    
                                          </div>
                                 </div>
                                 <div class="col-md-3">
                                    <label>Current Date and Time</label>
                                    <div>
                                   <?php
                                             $data = [
                                                 'name' => 'RevCurrentDate',
                                                 'id' => 'RevCurrentDate',
                                                 'class' => 'form-control',
                                                 'value' => $currentDate,
                                                  'readonly' => 'readonly'
                                             ];
                                             echo form_input($data);
                                             ?>    
                                          </div>
                                 </div>
                              </div>
                              <div calss="row">
                                 <div class="col-md-3">
                                    <label>Remark</label>
                                    <?php
                                       $data = array(
                                           'name' => 'reviewdBy',
                                           'id' => 'reviewdBy',
                                           'class' => 'form-control',
                                           'rows' => '3',
                                           'cols' => '40',
                                           'style' => 'width:418%',
                                           'value' => ''
                                         );
                                       echo form_textarea($data);
                                       ?> 
                                 </div>

                                <div class="col-md-9">
                                 <div class="form-check-inline">
                                          <input class="form-check-input ReviewAccept" type="radio" id="idReviewAcceptA" value="A" name="ReviewAcpRej" >
                                          <label class="form-check-label" for="idReviewAcceptA">
                                          Review Accept
                                          </label>
                                       </div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input ReviewReject" type="radio" id="idReviewRejectR" value="R" name="ReviewAcpRej" >
                                          <label class="form-check-label" for="idReviewRejectR">
                                          Review Reject
                                          </label>
                                       </div>
                                    </div>
                              </div>
                           </div>
                        </div>
                     </div> 


                      <div class="card verified d-none">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           Verified By<span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_21" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                     <label>User Name</label>
                                    <div>
                                   <?php
                                             $data = [
                                                 'name' => 'VeruserName',
                                                 'id' => 'VeruserName',
                                                 'class' => 'form-control',
                                                 'value' => $userName,
                                                  'readonly' => 'readonly'
                                             ];
                                             echo form_input($data);
                                             ?>    
                                          </div>
                                 </div>
                                 <div class="col-md-3">
                                    <label>Current Date and Time</label>
                                    <div>
                                   <?php
                                             $data = [
                                                 'name' => 'VerCurrentDate',
                                                 'id' => 'VerCurrentDate',
                                                 'class' => 'form-control',
                                                 'value' => $currentDate,
                                                  'readonly' => 'readonly'
                                             ];
                                             echo form_input($data);
                                             ?>    
                                          </div>
                                 </div>
                              </div>
                              <div calss="row">
                                 <div class="col-md-3">
                                    <label>Remark</label>
                                    <?php
                                       $data = array(
                                           'name' => 'verifiedBy',
                                           'id' => 'verifiedBy',
                                           'class' => 'form-control',
                                           'rows' => '3',
                                           'cols' => '40',
                                           'style' => 'width:418%',
                                           'value' => ''
                                         );
                                       echo form_textarea($data);
                                       ?> 
                                 </div>
                                 <div class="col-md-9">
                                 <div class="form-check-inline">
                                          <input class="form-check-input VerifiedAccept" type="radio" id="idVerifiedAcceptA" value="A" name="VerifiedAcpRej" >
                                          <label class="form-check-label" for="idVerifiedAcceptA">
                                          Verify Accept
                                          </label>
                                       </div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input VerifiedReject" type="radio" id="idVerifiedRejectR" value="R" name="VerifiedAcpRej" >
                                          <label class="form-check-label" for="idVerifiedRejectR">
                                          Revert
                                          </label>
                                       </div>

                                    </div>
                              </div>
                           </div>
                        </div>
                     </div> 


                     <div class="card approved d-none">
                        <div class="card-header ">
                           <a class="card-link " href="javascript:void(0)" >
                           Approved By <span class="float-right"></span>
                           </a>
                        </div>
                        <div id="section_22" class="collapse multi-collapse show" data-parent="#accordion">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-md-3">
                                     <label>User Name</label>
                                    <div>
                                   <?php
                                             $data = [
                                                 'name' => 'AppuserName',
                                                 'id' => 'AppuserName',
                                                 'class' => 'form-control',
                                                 'value' => $userName,
                                                  'readonly' => 'readonly'
                                             ];
                                             echo form_input($data);
                                             ?>    
                                          </div>
                                 </div>
                                 <div class="col-md-3">
                                    <label>Current Date and Time</label>
                                    <div>
                                   <?php
                                             $data = [
                                                 'name' => 'AppCurrentDate',
                                                 'id' => 'AppCurrentDate',
                                                 'class' => 'form-control',
                                                 'value' => $currentDate,
                                                  'readonly' => 'readonly'
                                             ];
                                             echo form_input($data);
                                             ?>    
                                          </div>
                                 </div>
                              </div>
                              <div calss="row">
                                 <div class="col-md-3">
                                    <label>Remark</label>
                                    <?php
                                       $data = array(
                                           'name' => 'approvedBy',
                                           'id' => 'approvedBy',
                                           'class' => 'form-control',
                                           'rows' => '3',
                                           'cols' => '40',
                                           'style' => 'width:418%',
                                           'value' => ''
                                         );
                                       echo form_textarea($data);
                                       ?> 
                                 </div>
                                 <div class="col-md-9">
                                 <div class="form-check-inline">
                                          <input class="form-check-input ApprovedAccept" type="radio" id="idApprovedAcceptA" value="A" name="ApprovedAcpRej" >
                                          <label class="form-check-label" for="idApprovedAcceptA">
                                          Approve
                                          </label>
                                       </div>
                                       <div class="form-check-inline">
                                          <input class="form-check-input ApprovedReject" type="radio" id="idApprovedRejectR" value="R" name="ApprovedAcpRej" >
                                          <label class="form-check-label" for="idApprovedRejectR">
                                          Revert
                                          </label>
                                       </div>

                                    </div>
                              </div>
                           </div>
                        </div>
                     </div> 
                     <input class="form-control INCIDENT_INVESTIGATION_IDD" autocomplete="off" type="hidden"  value="<?php echo (isset($detail['IncidentInvestigationData'])?$detail['IncidentInvestigationData']['INCIDENT_INVESTIGATION_ID']:"")?>" alt="<?php echo $i;?>"  name="INCIDENT_INVESTIGATION_IDD" id="INCIDENT_INVESTIGATION_IDD" />

                     <div class="col-md-offset-9 col-md-11 Approvesubmit d-none">
                                    <button type="submit" id="review_save" attr_sub = "1" class="btn btn-info">Submit</button>
                                    </div>
                                    <?php echo form_close(); ?>
                  </div>
               </div>


                   


            </div>
         </div>
   </div>

   </section>


   <!-- section content-->
</div>
<!--content-wrapper-->
</div>
<!--wrapper-->
<script>
   $(document).ready(function () {
       
//       $.validator.messages.accept = 'Accepts only jpg, jpeg, png';
//	$.validator.addClassRules("initialfilerequire", {
//	    accept: "png|jpeg|jpg|PNG|JPEG|JPG",
//	    required: true
//	}); 

   // text box hide and show and validate  -  Was an authority Involved
   $('[name="authorityInvol"]').change(function () {
    var authorityValue = $(this).val();
   if (authorityValue == 'Y') {
   $('.authorityInvolvedHide').removeClass('d-none');
    } else {
   $('.authorityInvolvedHide').addClass('d-none');
    }
    });

   var AuthorityValues = '<?php echo $detail['IncidentInvestigationData']['INC_AUTHORITY_INVOLVED']; ?>';
   if (AuthorityValues == 'Y') {
     $('.authorityInvolvedHide').removeClass('d-none');
  }
  else{
    $('.authorityInvolvedHide').addClass('d-none');
  }


   var InjuredPer = '<?php echo $detail['IncidentInvestigationData']['INJURED_PERSON']; ?>';
   if (InjuredPer == 'Y') {
     $('.InjuredPersonHide').removeClass('d-none');

      $(function() {
        var scntDiv = $('.injuredTable');
        var i = <?php echo (isset($detail['injuredAllDetails'])&&count($detail['injuredAllDetails']))?(count($detail['injuredAllDetails'])):1?>;
          
        $(document).on('click', '.addInjuredDet', function () {

          if (i < 10) {
                                                                                                                                               
                        $('<tr id="RowInjures'+i+'"><td><label>Name</label><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][injuredEmpName]" class="form-control injuredEmpName" id="injuredEmpName'+i+'" value=""></td><td class="col-md-1"><label>Sex</label><div><div class="form-check-inline"><input class="form-check-input" alt="'+i+'" type="radio" value="M" id="idInjuredMale'+i+'" name="injuredDatas['+i+'][injuredGen]" ><label class="form-check-label" for="idInjuredMale">Male</label></div></div><div class="form-check-inline"><input class="form-check-input" alt="'+i+'" type="radio" value="F" id="idInjuredFemale'+i+'" name="injuredDatas['+i+'][injuredGen]"> <label class="form-check-label" for="idInjuredFemale">Female</label></div><span class="error idtype1error"></span></td><td><label>Age</label><input type = "text" minlength="1" alt="'+i+'" maxlength="3" name= "injuredDatas['+i+'][age]" class="form-control age" id="age'+i+'" value=""></td><td><label>Job Title</label><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][jobTitle]" class="form-control jobTitle" id="jobTitle'+i+'" value=""></td><td><label>Citizenship</label><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][citizenship]" class="form-control citizenship" id="citizenship'+i+'" value=""></td><td><label>ID type</label><select class="form-control injuredIdType" alt="'+i+'"  name="injuredDatas['+i+'][injuredIdType]"><option value="">Select - Idtype </option><option value="IC" >IC</option> <option value="PASSPORT">Passport</option></select></td><td><label>IC Passport No</label><div><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][passportNo]" class="form-control passportNo" id="passportNo'+i+'" value=""></td><td><label>Contractor/Company Name</label><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][injuredCompanyName]" class="form-control injuredCompanyName" id="injuredCompanyName'+i+'" value=""></td><td><label>Injury Type</label><div><div><input type = "text" alt="'+i+'"  name= "injuredDatas['+i+'][InjuryType]" class="form-control InjuryType" id="InjuryType'+i+'" value=""></div></div></td><td><label>Body part effected</label><div><div><select class="form-control bodyPart" alt="'+i+'" id="bodyPart'+i+'" name= "injuredDatas['+i+'][bodyPart]"><div class="col-md-3"><td class= "ImageHide d-none"><div><img id="partsImg'+i+'" src=""></div></td></div><div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                      
    }
        i++;    
          
     });
                                                                                                                                      
});

   }
   else{
     $('.InjuredPersonHide').addClass('d-none');
   }

   // text box hide and show   -  Injured Person (IP) Details (provide the details of all IPs involved) 

   $('[name="InjuredPer"]').change(function () {
   var injuredValue = $(this).val();
   if (injuredValue == 'Y') {
   $('.InjuredPersonHide').removeClass('d-none');
        
  // Injured Person (IP) Details (provide the details of all IPs involved)   -  Multiple add
   
   $(function() {
        var scntDiv = $('.injuredTable');
        var i = <?php echo (isset($detail['injuredAllDetails'])&&count($detail['injuredAllDetails']))?(count($detail['injuredAllDetails'])):1?>;
         var z=1;
        
          
        $(document).on('click', '.addInjuredDet', function () {

          if (i < 10) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                        $('<tr id="RowInjures'+i+'"><td><label>Name</label><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][injuredEmpName]" class="form-control injuredEmpName" id="injuredEmpName'+i+'" value=""></td><td class="col-md-1"><label>Sex</label><div><div class="form-check-inline"><input class="form-check-input" alt="'+i+'" type="radio" value="M" id="idInjuredMale'+i+'" name="injuredDatas['+i+'][injuredGen]" ><label class="form-check-label" for="idInjuredMale">Male</label></div></div><div class="form-check-inline"><input class="form-check-input" alt="'+i+'" type="radio"  value="F" id="idInjuredFemale'+i+'" name="injuredDatas['+i+'][injuredGen]"> <label class="form-check-label" for="idInjuredFemale">Female</label></div><span class="error idtype1error"></span></td><td><label>Age</label><input type = "text" minlength="1" alt="'+i+'" maxlength="3" name= "injuredDatas['+i+'][age]" class="form-control age" id="age'+i+'" value=""></td><td><label>Job Title</label><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][jobTitle]" class="form-control jobTitle" id="jobTitle'+i+'" value=""></td><td><label>Citizenship</label><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][citizenship]" class="form-control citizenship" id="citizenship'+i+'" value=""></td><td><label>ID type</label><select class="form-control injuredIdType" alt="'+i+'" name="injuredDatas['+i+'][injuredIdType]"><option value="">Select - Idtype </option><option value="IC" >IC</option> <option value="PASSPORT">Passport</option></select></td><td><label>IC Passport No</label><div><input type = "text" alt="'+i+'"  name= "injuredDatas['+i+'][passportNo]" maxlength="15" class="form-control passportNo" id="passportNo'+i+'" value=""></td><td><label>Contractor/Company Name</label><input type = "text" alt="'+i+'"  name= "injuredDatas['+i+'][injuredCompanyName]" class="form-control injuredCompanyName" id="injuredCompanyName'+i+'" value=""></td><td><label>Injury Type</label><div><div><input type = "text" alt="'+i+'" name= "injuredDatas['+i+'][InjuryType]" class="form-control InjuryType" id="InjuryType'+i+'" value=""></div></div></td><td><label>Body part effected</label><div><div><select class="form-control bodyPart" alt="'+i+'" id="bodyPart'+i+'" name= "injuredDatas['+i+'][bodyPart]"><option value="">Select - Emp </option><?php foreach($bodyPartMainData as $bm){ ?><option value="<?php echo $bm['PART_ID']?>" <?php echo (isset($detail['investigationAllDetails'][$i])&&$detail['investigationAllDetails'][$i]['BODY_PART_ID']==$bm['PART_ID'])?"selected":''?>><?php echo $bm['MAIN_BODY_PART_NAME']?></option><?php } ?></select></div></div></td> <div class="col-md-3"> <div class="col-md-3"><td class= "ImageHide d-none"><div><img id="partsImg'+i+'" src=""></div></td></div> <div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                  
       
    }
        i++;    
          
     });
                                                                                                                                      
});


    } else {
   $('.InjuredPersonHide').addClass('d-none');
    }
    });


   var assetDetails = '<?php echo $detail['IncidentInvestigationData']['ASSET_DETAILS']; ?>';
   if (assetDetails == 'Y') {
   $('.AssetDetailsHide').removeClass('d-none');
      
       $(function() {
        var scntDiv = $('.AssetTable');
        var i = <?php echo (isset($detail['AssetAllDetails'])&&count($detail['AssetAllDetails']))?(count($detail['AssetAllDetails'])):1?>;
         var z=1;
        
          
        $(document).on('click', '.addAssetDet', function () {
                  if (i < 10) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                        $('<tr id="RowAsset'+i+'"><td><label>Description </label><div><textarea cols="5" rows="2" class="form-control"  name="assetDatas['+i+'][assetDescription]" id="assetDescription'+i+'"></textarea></div></td><td> <label>Name of Operator/ Driver /Vessel Master</label><div><input type = "text" alt="'+i+'" name= "assetDatas['+i+'][assetNameOfOperator]" class="form-control assetNameOfOperator" id="assetNameOfOperator'+i+'" value=""></div></td><td><label>Phone No</label><div><input type = "text" alt="'+i+'"  maxlength="15" name= "assetDatas['+i+'][assetPhone]" class="form-control assetPhone" id="assetPhone'+i+'" value=""></div></td><td><label>Owner/Company Name </label><div><input type = "text" alt="'+i+'"  name= "assetDatas['+i+'][assetOwner]" class="form-control assetOwner" id="assetOwner'+i+'" value=""></div></td><td><label>Plate No </label> <div><input type = "text" alt="'+i+'" name= "assetDatas['+i+'][assetPlate]" class="form-control assetPlate" id="assetPlate'+i+'" value=""></div></td><td><label>Estimated Cost of Damage></label><div><input type = "text" alt="'+i+'"  name= "assetDatas['+i+'][assetEstimate]" class="form-control assetEstimate" id="assetEstimate'+i+'" value=""></div></td><div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                     
    }
        i++;    
          
     });
                                                                                                                                      
});
    }
    
    else{
   $('.AssetDetailsHide').addClass('d-none');
    }

   // text box hide and show   -  Asset Details (Provide the details of all assets involved) 

   $('[name="assetDetails"]').change(function () {
   var injuredValue = $(this).val();
   if (injuredValue == 'Y') {
   $('.AssetDetailsHide').removeClass('d-none');

   // Asset Details (Provide the details of all assets involved)   -  Multiple add
   

   $(function() {
        var scntDiv = $('.AssetTable');
        var i = <?php echo (isset($detail['AssetAllDetails'])&&count($detail['AssetAllDetails']))?(count($detail['AssetAllDetails'])):1?>;
         var z=1;
        
          
        $(document).on('click', '.addAssetDet', function () {
        if (i < 10) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                        $('<tr id="RowAsset'+i+'"><td><label>Description </label><div><textarea cols="5" rows="2" class="form-control"  name="assetDatas['+i+'][assetDescription]" id="assetDescription'+i+'"></textarea></div></td><td> <label>Name of Operator/ Driver /Vessel Master</label><div><input type = "text" alt="'+i+'"  name= "assetDatas['+i+'][assetNameOfOperator]" class="form-control assetNameOfOperator" id="assetNameOfOperator'+i+'" value=""></div></td><td><label>Phone No</label><div><input type = "text" alt="'+i+'"  maxlength="15" name= "assetDatas['+i+'][assetPhone]" class="form-control assetPhone" id="assetPhone'+i+'" value=""></div></td><td><label>Owner/Company Name </label><div><input type = "text" alt="'+i+'" name= "assetDatas['+i+'][assetOwner]" class="form-control assetOwner" id="assetOwner'+i+'" value=""></div></td><td><label>Plate No </label> <div><input type = "text" alt="'+i+'" name= "assetDatas['+i+'][assetPlate]" class="form-control assetPlate" id="assetPlate'+i+'" value=""></div></td><td><label>Estimated Cost of Damage</label><div><input type = "text" alt="'+i+'" name= "assetDatas['+i+'][assetEstimate]" class="form-control assetEstimate" id="assetEstimate'+i+'" value=""></div></td><div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                      

   
    }
        i++;    
          
     });
                                                                                                                                      
});
    } else {
   $('.AssetDetailsHide').addClass('d-none');
    }
    });

    // avoid txt and number - in textbox - validation

    $(document).ready(function () {
           $(".SupervisorempName").keypress(function (e) {
               var key = e.keyCode;
               if (key >= 48 && key <= 57) {
                   e.preventDefault();
               }
           });
       });
   
   $(document).ready(function () {
           $("#empName").keypress(function (e) {
               var key = e.keyCode;
               if (key >= 48 && key <= 57) {
                   e.preventDefault();
               }
           });
       });
         
    $(document).ready(function () {
           $(".injuredEmpName").keypress(function (e) {
               var key = e.keyCode;
               if (key >= 48 && key <= 57) {
                   e.preventDefault();
               }
           });
       });

    $(document).ready(function () { 
           $("#designation").keypress(function (e) {
               var key = e.keyCode;
               if (key >= 48 && key <= 57) {
                   e.preventDefault();
               }
           });
       });
    
    $(document).ready(function () { 
           $(".jobTitle").keypress(function (e) {
               var key = e.keyCode;
               if (key >= 48 && key <= 57) {
                   e.preventDefault();
               }
           });
       });

     $(document).ready(function () { 
           $(".personName").keypress(function (e) {
               var key = e.keyCode;
               if (key >= 48 && key <= 57) {
                   e.preventDefault();
               }
           });
       });

    $(document).ready(function () { 
           $(".perJobTitle").keypress(function (e) {
               var key = e.keyCode;
               if (key >= 48 && key <= 57) {
                   e.preventDefault();
               }
           });
       });
    $(document).ready(function () { 
           $(".assetNameOfOperator").keypress(function (e) {
               var key = e.keyCode;
               if (key >= 48 && key <= 57) {
                   e.preventDefault();
               }
           });
       });



    $(function() {
        var scntDiv = $('.supervisorTable');
        var i = <?php echo (isset($detail['superiorAllDetails'])&&count($detail['superiorAllDetails']))?(count($detail['superiorAllDetails'])):1?>;
         var z=1;
        
          
        $('#addSuperDet').on('click', function() {
             if (i < 5 ) { 
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                        $('<tr id="Rowhide'+i+'"><td><label>Employee id</label><input type = "text"  alt="'+i+'" name= "superiorDatas['+i+'][supEmployeeId]" class="form-control SupervisorempIds" id="SupervisorempIds'+i+'" value=""></td><td><label>Name </label><input type = "text" name= "superiorDatas['+i+'][supEmployeeName]" class="form-control SupervisorempName" id="SupervisorempName'+i+'" value=""></td><td><label>Phone </label><input type = "text" name= "superiorDatas['+i+'][mobile]" class="form-control mobile" id="mobile'+i+'" maxlength = "15" value=""><td><label>Present</label><div><div class="form-check-inline"><input class="form-check-input" type="radio" value="Y" id="idsuperiorPresentY'+i+'" name="superiorDatas['+i+'][present]" ><label class="form-check-label" for="idsuperiorPresentY">Yes</label></div><div class="form-check-inline"><input class="form-check-input" type="radio" value="N" id="idsuperiorPresentN'+i+'"   name="superiorDatas['+i+'][present]"><label class="form-check-label" for="idsuperiorPresentN">No</label></div></div></td><div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                       // alert(i);
                      
             
        
         
       }
        i++;    
          
     });
                                                                                                                                      
});

    // Delete Details

    function deleteColumnForIncident(id,table,pri_clm){
     if(id !='' && table!='' && pri_clm!=''){
     var url = "<?php echo BASE_URL() . "incident/DeleteAllDetails" ?>";
     var data = {id:id,table:table,pri_clm:pri_clm, '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'};
        $.ajax({
                type:'POST',
                url:url,
                data:data,
                success: function(data){
                  
                  }
                });
              }
            }


    $('.supervisorTable').on('click', ".delete", function(e) {
    var id = $(this).attr('attr');
    var table = $(this).attr('attr_table');
    var alt_del = $(this).attr('alt');
    $('#Rowhide'+alt_del).hide();
    var pri_clm = $(this).attr('attr_tblid');
    //$(document).on('click' , '#save' , function(){
    $('#save').on('click' , function(){
    deleteColumnForIncident(id,table,pri_clm);
    });
    $(this).closest('tr').remove();
    e.preventDefault();
    });

    $('.InvestigationTable').on('click', ".delete", function(e) {
        //alert(2);
    var id = $(this).attr('attr');
    var table = $(this).attr('attr_table');
    var alt_del = $(this).attr('alt');
    $('#Rowperson'+alt_del).hide();
    var pri_clm = $(this).attr('attr_tblid');
    $('#save').on('click' , function(){

    deleteColumnForIncident(id,table,pri_clm);
    });
    $(this).closest('tr').remove();
    e.preventDefault();
    });

    $('.InjuredPersonHide').on('click', ".delete", function(e) {
    var id = $(this).attr('attr');
    var table = $(this).attr('attr_table');
    var alt_del = $(this).attr('alt');
    $('#RowInjures'+alt_del).hide();
    var pri_clm = $(this).attr('attr_tblid');
   $('#save').on('click' , function(){
    deleteColumnForIncident(id,table,pri_clm);
    });
    $(this).closest('tr').remove();
    e.preventDefault();
    });

    $('.AssetTable').on('click', ".delete", function(e) {
    var id = $(this).attr('attr');
    var table = $(this).attr('attr_table');
    var alt_del = $(this).attr('alt');
    $('#RowAsset'+alt_del).hide();
    var pri_clm = $(this).attr('attr_tblid');
    $('#save').on('click' , function(){
    deleteColumnForIncident(id,table,pri_clm);
    });
    $(this).closest('tr').remove();
    e.preventDefault();
    });

    $('.personInterTable').on('click', ".delete", function(e) {
    var id = $(this).attr('attr');
    var table = $(this).attr('attr_table');
    var alt_del = $(this).attr('alt');
    $('#RowInterView'+alt_del).hide();
    var pri_clm = $(this).attr('attr_tblid');
   $('#save').on('click' , function(){
    deleteColumnForIncident(id,table,pri_clm);
    });
    $(this).closest('tr').remove();
    e.preventDefault();
    });

    $('.circumstanceTable').on('click', ".delete", function(e) {
    var id = $(this).attr('attr');
    var table = $(this).attr('attr_table');
    var alt_del = $(this).attr('alt');
    $('#RowCircumstance'+alt_del).hide();
    var pri_clm = $(this).attr('attr_tblid');
    $('#save').on('click' , function(){
    deleteColumnForIncident(id,table,pri_clm);
    });
    $(this).closest('tr').remove();
    e.preventDefault();
    });

    $('.ActivePlanTable').on('click', ".delete", function(e) {
    var id = $(this).attr('attr');
    var table = $(this).attr('attr_table');
    var alt_del = $(this).attr('alt');
    $('#RowActionPlan'+alt_del).hide();
    var pri_clm = $(this).attr('attr_tblid');
    $('#save').on('click' , function(){
    deleteColumnForIncident(id,table,pri_clm);
    });
    $(this).closest('tr').remove();
    e.preventDefault();
    });

    $('.AttachTable').on('click', ".delete", function(e) {
    var id = $(this).attr('attr');
    var table = $(this).attr('attr_table');
    var alt_del = $(this).attr('alt');
    $('#RowAttach'+alt_del).hide();
    var pri_clm = $(this).attr('attr_tblid');
    $('#save').on('click' , function(){
    deleteColumnForIncident(id,table,pri_clm);
    });
    $(this).closest('tr').remove();
    e.preventDefault();
    });

    

  
   // Persons Interviewed - Multiple add
   
     $(function() {
        var scntDiv = $('.personInterTable');
        var i = <?php echo (isset($detail['personInterviewd'])&&count($detail['personInterviewd']))?(count($detail['personInterviewd'])):1?>;

        $(document).on('click', '.addPersonInter', function () {

          if (i < 10) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                
                        $('<tr id="RowInterView'+i+'"><td><label>Employee id </label><input type = "text" alt="'+i+'" name= "personDatas['+i+'][perEmployeeId]" class="form-control personEmpIds" id="personEmpIds'+i+'" value=""></td><td><label>Name </label><input type = "text" name= "personDatas['+i+'][perEmployeeName]" class="form-control personName" id="personName'+i+'" value=""></td><td><label>Job Title </label><input type = "text" name= "personDatas['+i+'][personJobTitle]" class="form-control perJobTitle" id="perJobTitle'+i+'" value=""></td><td><label>Phone </label><input type = "text" maxlength = "15" name= "personDatas['+i+'][personMobile]" class="form-control perMobile" id="perMobile'+i+'" value=""></td>div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
            }
           
        i++;    
          
     });
                                                                                                                                      
});

 

   // Action Plan (All action to be transferred to “Incident/Accident Tracking and Recording Register”   -  Multiple add

   $(function() {
        var scntDiv = $('.ActivePlanTable');
        var i = <?php echo (isset($detail['activePlanAllDetails'])&&count($detail['activePlanAllDetails']))?(count($detail['activePlanAllDetails'])):1?>;
         
        $(document).on('click', '.addActionPlanDet', function () { 
             if (i < 10) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                        $('<tr id="RowActionPlan'+i+'"> <td><label>Corrective / Preventive</label><div><textarea cols="5" rows="2" class="form-control" name="activePlanDatas['+i+'][activePreventive]" id="activePreventive'+i+'"></textarea></div></td><td><label>Responsibility (by whom?)</label><div><select class="form-control activeResponName"  alt="'+i+'" name="activePlanDatas['+i+'][activeResponName]"> <option value="">Select - Emp </option><?php foreach($employeeNameDetails as $em){?><option value="<?php echo $em['EMP_AUTO_ID']?>" <?php echo (isset($detail['activePlanAllDetails'][$i])&&$detail['activePlanAllDetails'][$i]['EMP_AUTO_ID']==$em['EMP_AUTO_ID'])?"selected":''?>><?php echo $em['EMP_NAME']?></option><?php } ?></select></div></td><td><label>Date by when</label><input type="text" name="activePlanDatas['+i+'][activeDate]" class="form-control datepick" value="" autocomplete="off"/></td><div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                     }
                      
     
        i++;    
          
     });
                                                                                                                                      
});

   

   // Attachments (Witness statement, training record, photo/sketch, division report etc)   -  Multiple add

   $(function() {
        var scntDiv = $('.AttachTable');
        var i = <?php echo (isset($detail['attachAllDetail'])&&count($detail['attachAllDetail']))?(count($detail['attachAllDetail'])):1?>;
         
        $(document).on('click', '.addAttachDetails', function () { 
       if (i < 20) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                        $('<tr id="RowAttach'+i+'"> <td><label>Upload </label><div><input type="file"  name="AttachDatas['+i+'][uploadFile]"  id="uploadFile'+i+'" class="form-control uploadFile" /><span class="AttachedDetal"></span><span class="error idtype1error"></span> </div></td><td> <label>Description</label><div><textarea cols="5" rows="2" class="form-control"  name="AttachDatas['+i+'][attachDescription]"  id="attachDescription'+i+'"></textarea></div></td><div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                      
      }
        i++;    
          
     });
                                                                                                                                      
});


   // Investigation Team   -  Multiple add

   $(function() {
        var scntDiv = $('.InvestigationTable');
        var i = <?php echo (isset($detail['investigationAllDetails'])&&count($detail['investigationAllDetails']))?(count($detail['investigationAllDetails'])):1?>;
         
        $(document).on('click', '.addInvestigationDet', function () {   
       if (i < 5) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                        $('<tr id="Rowperson'+i+'"><td><label>Employee name</label><div><select class="form-control invesEmployeeName" alt="'+i+'" name="invesEmployeeInform['+i+'][employeeInvesName]"> <option value="">Select - Emp </option><?php foreach($employeeNameDetails as $em){?><option value="<?php echo $em['EMP_AUTO_ID']?>" <?php echo (isset($detail['investigationAllDetails'][$i])&&$detail['investigationAllDetails'][$i]['EMP_AUTO_ID']==$em['EMP_AUTO_ID'])?"selected":''?>><?php echo $em['EMP_NAME']?></option><?php } ?></select></div></td><td><label>Employee Id </label><div><input type = "text" alt="'+i+'" name= "invesEmployeeInform['+i+'][invesEmployeeid]" class="form-control InvesEmployeeId" id="InvesEmployeeId'+i+'" value="" readonly></div></td><td><label>Designation</label> <div><input type = "text" alt="'+i+'" name= "invesEmployeeInform['+i+'][invesDesignation]" class="form-control invesDesignation" id="invesDesignation'+i+'" value="" readonly></div> <input type = "hidden" alt="'+i+'" name= "invesEmployeeInform['+i+'][invesDesignationId]" class="form-control invesDesignationId" id="invesDesignationId'+i+'" value="" readonly></td><td><label>Phone No</label><div><input type = "text"  alt="'+i+'" name= "invesEmployeeInform['+i+'][empMobile]" maxlength="15" class="form-control empMobile" id="empMobile'+i+'" value=""></div></td><div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                      
      }
        i++;    
          
     });
                                                                                                                                      
});


  
   
   $(function() {
        var scntDiv = $('.circumstanceTable');
        
        var i = <?php echo (isset($detail['circumstanceDetails'])&&count($detail['circumstanceDetails']))?(count($detail['circumstanceDetails'])):1?>;
        var j =  i + 1 ;
        $(document).on('click', '.addCircumstance', function () {
       
        if( i == 0){

          $('<tr id="RowCircumstance'+i+'"><td></td><td><label></label><div><textarea cols="5" rows="2" class="form-control"  name="circumstanceDatas['+i+'][circumDescrOne]" id="circumDescrOne'+i+'"></textarea></div></td><td> <label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><div class="col-md-3"><td> <label></label><div><textarea cols="5" rows="2" class="form-control"  name="circumstanceDatas['+i+'][circumDescrTwo]" id="circumDescrTwo'+i+'"></textarea></div><td><label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><td><label></label><div><textarea cols="5" rows="2" class="form-control"  name="circumstanceDatas['+i+'][circumDescrThree]" id="circumDescrThree'+i+'"></textarea></div></td><td><label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><td><label></label><div><textarea cols="5" rows="2" class="form-control"  name="circumstanceDatas['+i+'][circumDescrFour]" id="circumDescrFour'+i+'"></textarea></div></td><td><label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><td> <label></label><div><textarea cols="5" rows="2" class="form-control"  name="circumstanceDatas['+i+'][circumDescrFive]" id="circumDescrFive'+i+'"></textarea></div> </td><td><label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div><input class="form-control COUNT_COLUMN"  type="hidden"  value="'+j+'" alt="'+i+'"  name="circumstanceDatas['+i+'][COUNT_COLUMN]" id="COUNT_COLUMN'+i+'" /></td>div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);

        } 

        else if ( i % 2 == 0) {
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          
                        $('<tr id="RowCircumstance'+i+'"><td> <label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><td><label></label><div><textarea cols="5" rows="2" class="form-control circumDescrOne"  name="circumstanceDatas['+i+'][circumDescrOne]" id="circumDescrOne'+i+'"></textarea></div></td><td> <label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><div class="col-md-3"><td> <label></label><div><textarea cols="5" rows="2" class="form-control circumDescrTwo"  name="circumstanceDatas['+i+'][circumDescrTwo]" id="circumDescrTwo'+i+'"></textarea></div><td><label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><td><label></label><div><textarea cols="5" rows="2" class="form-control circumDescrThree"  name="circumstanceDatas['+i+'][circumDescrThree]" id="circumDescrThree'+i+'"></textarea></div></td><td><label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><td><label></label><div><textarea cols="5" rows="2" class="form-control circumDescrFour" name="circumstanceDatas['+i+'][circumDescrFour]" id="circumDescrFour'+i+'"></textarea></div></td><td><label></label><div><i class="fas fa-arrow-right" style="font-size: 2em;"></i></div></td><td> <label></label><div><textarea cols="5" rows="2" class="form-control circumDescrFive"  name="circumstanceDatas['+i+'][circumDescrFive]" id="circumDescrFive'+i+'"></textarea></div> </td><td><label></label><div><i class="fas fa-arrow-down" style="font-size: 2em;"></i></div><input class="form-control COUNT_COLUMN"  type="hidden"  value="'+j+'" alt="'+i+'"  name="circumstanceDatas['+i+'][COUNT_COLUMN]" id="COUNT_COLUMN'+i+'" /></td><div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);
                      
     

        
           }
           else{
                        $('<tr id="RowCircumstance'+i+'"><td> <label></label><div><i class="fas fa-arrow-down" style="font-size: 2em;"></i></div></td><td><label></label><div><textarea cols="5" rows="2" class="form-control circumDescrOne"  name="circumstanceDatas['+i+'][circumDescrOne]" id="circumDescrOne'+i+'"></textarea></div></td><td> <label></label><div><i class="fas fa-arrow-left" style="font-size: 2em;"></i></div></td><div class="col-md-3"><td> <label></label><div><textarea cols="5" rows="2" class="form-control circumDescrTwo"  name="circumstanceDatas['+i+'][circumDescrTwo]" id="circumDescrTwo'+i+'"></textarea></div><td><label></label><div><i class="fas fa-arrow-left" style="font-size: 2em;"></i></div></td><td><label></label><div><textarea cols="5" rows="2" class="form-control circumDescrThree"  name="circumstanceDatas['+i+'][circumDescrThree]" id="circumDescrThree'+i+'"></textarea></div></td><td><label></label><div><i class="fas fa-arrow-left" style="font-size: 2em;"></i></div></td><td><label></label><div><textarea cols="5" rows="2" class="form-control circumDescrFour"  name="circumstanceDatas['+i+'][circumDescrFour]" id="circumDescrFour'+i+'"></textarea></div></td><td><label></label><div><i class="fas fa-arrow-left" style="font-size: 2em;"></i></div></td><td> <label></label><div><textarea cols="5" rows="2" class="form-control circumDescrFive"  name="circumstanceDatas['+i+'][circumDescrFive]" id="circumDescrFive'+i+'"></textarea></div> </td><td><label></label><div><i class="fas fa-arrow-left" style="font-size: 2em;"></i></div><input class="form-control COUNT_COLUMN"  type="hidden"  value="'+j+'" alt="'+i+'"  name="circumstanceDatas['+i+'][COUNT_COLUMN]" id="COUNT_COLUMN'+i+'" /></td>div class="col-md-3"><td><button type="button" alt="'+i+'" class="fa fa-trash delete" id="delete" title="Delete file"></button></td></div></tr>').appendTo(scntDiv);

           }

           i++; 
           j++;
     });
                                                                                                                                      
});


    //Root cause analysis - Upload file
   
   $(document).on('change','.initialfilerequire',function(){
   alert(2);
   
           var file = this.files[0];
           alert(file);
           var ext = $(this).val().split('.').pop().toLowerCase();
           if($.inArray(ext, ['png','jpg','jpeg','pdf','PNG','JPG','JPEG','PDF']) == -1) {
                $(this).parents('div').find('.rootCauseAnly').html('<td style="color:red">Only jpg, jpeg, png, pdf files are allowed!</td>');
                 $(this).parents('div').find('.rootCauseAnly').show().delay(5000).fadeOut();
                 $(this).val('');
                 return false;
             }
             else 
             {
             
               $(this).parents('div').find('.rootCauseAnly').html('');
             }

             if(file.size>1000000)
           {
               $(this).parents('div').find('.rootCauseAnly').html('<td style="color:red">File size must be less than 2Mb</td>');
                $(this).parents('div').find('.rootCauseAnly').show().delay(5000).fadeOut();
               $(this).val('');
               return false;
           }
             else
              {
                $(this).parents('div').find('.rootCauseAnly').html('');
              }
           
          });

   
   // Attachments  -  Upload and Validation

   $(document).on('change','input[type="file"].uploadFile',function(){
     
         var file = this.files[0];
           var ext = $(this).val().split('.').pop().toLowerCase();
           if($.inArray(ext, ['png','jpg','jpeg','pdf','PNG','JPG','JPEG','PDF']) == -1) {
                $(this).parents('tr').find('.AttachedDetal').html('<td style="color:red">Only jpg, jpeg, png, pdf files are allowed!</td>');
                 $(this).parents('tr').find('.AttachedDetal').show().delay(5000).fadeOut();
                 $(this).val('');
                 return false;
             }
             else
             {
             
               $(this).parents('tr').find('.AttachedDetal').html('');
             }
             if(file.size>1000000)
           {
               $(this).parents('tr').find('.AttachedDetal').html('<td style="color:red">File size must be less than 2Mb</td>');
                $(this).parents('tr').find('.AttachedDetal').show().delay(5000).fadeOut();
               $(this).val('');
               return false;
           }
             else
              {
                $(this).parents('tr').find('.AttachedDetal').html('');
              }

        });

   $("#investformReview").validate({
    rules: {
        'reviewdBy':{
         required:true,
         programming_char:true,
        },
        'ReviewAcpRej':{
         required:true,
         programming_char:true,
        },
        'verifiedBy':{
         required:true,
         programming_char:true,
        },
        'VerifiedAcpRej':{
         required:true,
         programming_char:true,
        },
        'approvedBy':{
         required:true,
         programming_char:true,
        },
        'ApprovedAcpRej':{
         required:true,
         programming_char:true,
        },
    }
   });


   // Form Validation
   $('#save').on('click' , function(){

      $("#investform").validate({ 
           rules: {
           	'eventDate':{
           		required:true,
                        
           	},
               'eventTime': {
                   required: true,
                   
               },
               'eventLocation': {
                   required: true,
               },
               'specificLocation': {
                   required: true,
               },
               'workrelated':{
               	required:true,
                programming_char:true,
               },
               'activity':{
               	required:true,
                programming_char:true,
               },
               'assetDetails':{
                  required:true,
                  programming_char:true,
               },
               'recommendation':{
                  required:true,
                  programming_char:true,
               },
               'InjuredPer':{
                  required:true,
                  programming_char:true,
               },
               'authorityInvol':{
                  required:true,
                  programming_char:true,
               },
               'accidentAvoidab':{
                  required:true,
                  programming_char:true,
               },
               'empcont':{
               	required:true,
                programming_char:true,
               },
   
               'empName': {
                   required: true,
                   programming_char:true,
                   
               },
               'designation': {
                   required: true,
                   programming_char:true,
               },
               'empPhnNo': {
                   required: true,
                   programming_char:true,
               },
               
               'description': {
                   required: true,
                   maxlength: 500,
                   minlength: 2,
                   programming_char:true,
               },
               'files[0]':{
               	required:true,
                programming_char:true,
               },
               'hazardRisk':{
               	required:true,
                programming_char:true,
               },
               'authorityInvolved':{
                  required:true,
                  programming_char:true,
               },
               'possibleCause':{
               	required: true,
                   maxlength: 500,
                   minlength: 2,
                   programming_char:true,
               },
               'innvesticationSum':{
                  required:true,
               },  
               'immuediateCause':{
                  required:true,
                  programming_char:true,
                  
               },
               'contributingCause':{
                  required:true,
                  programming_char:true,
               }, 
               'superiorDatas[0][supEmployeeId]':{
                  required:true,
                  programming_char:true,
               },
               'superiorDatas[0][supEmployeeName]':{
                  required:true,
                  programming_char:true,
               },
               'superiorDatas[0][mobile]':{
                  required:true,
                  programming_char:true,
               },
               'superiorDatas[0][present]':{
                  required:true,
                  programming_char:true,
               },
               'invesEmployeeInform[0][employeeInvesName]':{
                  required:true,
                  programming_char:true,
               },
               'invesEmployeeInform[0][empMobile]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][injuredEmpName]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][injuredGen]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][age]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][jobTitle]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][citizenship]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][injuredIdType]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][passportNo]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][injuredCompanyName]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][InjuryType]':{
                  required:true,
                  programming_char:true,
               },
               'injuredDatas[0][bodyPart]':{
                  required:true,
                  programming_char:true,
               },
               'assetDatas[0][assetDescription]':{
                  required:true,
                  programming_char:true,
               },
               'assetDatas[0][assetNameOfOperator]':{
                  required:true,
                  programming_char:true,
               },
               'assetDatas[0][assetPhone]':{
                  required:true,
                  programming_char:true,
               },
               'assetDatas[0][assetOwner]':{
                  required:true,
                  programming_char:true,
               },
               'assetDatas[0][assetPlate]':{
                  required:true,
                  programming_char:true,
               },
               'assetDatas[0][assetEstimate]':{
                  required:true,
                  programming_char:true,
               },
               'personDatas[0][perEmployeeId]':{
                  required:true,
                  programming_char:true,
               },
               'personDatas[0][perEmployeeName]':{
                  required:true,
                  programming_char:true,
               },
               'personDatas[0][personJobTitle]':{
                  required:true,
                  programming_char:true,
               },
               'personDatas[0][personMobile]':{
                  required:true,
                  programming_char:true,
               },
               'circumstanceDatas[0][circumDescrOne]':{
                  required:true,
                  programming_char:true,
               },
               'circumstanceDatas[0][circumDescrTwo]':{
                  required:true,
                  programming_char:true,
               },
               'circumstanceDatas[0][circumDescrThree]':{
                  required:true,
                  programming_char:true,
               },
               'circumstanceDatas[0][circumDescrFour]':{
                  required:true,
                  programming_char:true,
               },
               'circumstanceDatas[0][circumDescrFive]':{
                  required:true,
                  programming_char:true,
               },
               'activePlanDatas[0][activePreventive]':{
                  required:true,
                  programming_char:true,
               },
               'activePlanDatas[0][activeResponName]':{
                  required:true,
                  programming_char:true,
               },
               'activePlanDatas[0][activeDate]':{
                  required:true,
                  programming_char:true,
               },
               'AttachDatas[0][attachDescription]':{
                  required:true,
                  programming_char:true,
               },

           }
       });
   });
   
    
   // Auto fetch for Employee Details
   
   $(document).on('change' , '.invesEmployeeName' , function(){
     
     var employeeId = $(this).val();
     var alt = $(this).attr('alt');
     
     var url = "<?php echo BASE_URL() . "incident/FetchEmployeeDetails" ?>";
     var data = {employeeId:employeeId, '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'};

     $.ajax({
              type : 'post',
              url : url,
              data: data,
              cache: false,
              success : function(data)
              {
              
               var obj = jQuery.parseJSON( data );
              
                $('#InvesEmployeeId'+alt).val(obj.EMP_ID);
                $('#invesDesignation'+alt).val(obj.DESIGNATION_NAME);
                $('#invesDesignationId'+alt).val(obj.EMP_DESIGNATION_ID);
              }
          });
   
   });

  //  var MainBodyPart = '<?php echo $detail['injuredAllDetailsBody'][0]['BODY_PART_ID']; ?>';
  //  if(MainBodyPart !=''){
  //     var alt = '0';
  //     var bodyValue = $('#bodyPart'+alt).val();
  //     getSubBodyPart(bodyValue , alt);
  //  }

  // // Sub Body Part .
  
  // $(document).on('change' , '.bodyPart' , function(){
  //    var alt = $(this).attr('alt');
  //    var bodyValue = $('#bodyPart'+alt).val();
  //    getSubBodyPart(bodyValue , alt);
   
  //  });

  // function getSubBodyPart(bodyValue,alt){
     
  //    var url = "<?php echo BASE_URL() . "incident/SubBodyDetail" ?>";
  //    var data = {bodyValue:bodyValue, '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'};

  //    $.ajax({
  //             type : 'post',
  //             url : url,
  //             data: data,
  //             cache: false,
  //             success : function(data)
  //             {
  //             $('.SubbodyPart').html(data);
  //             //$('#SubbodyPart'+alt).html(data);
  //             }
  //         });
  // }

  $(document).on('change' , '.bodyPart' , function(){
    var alt = $(this).attr('alt');
    var bodyValue = $('#bodyPart'+alt).val();

    var url = "<?php echo BASE_URL() . "incident/SubBodyDetail" ?>";
    var data = {bodyValue:bodyValue, '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'};
    $.ajax({
              type : 'post',
              url : url,
              data: data,
              cache: false,
              success : function(data)
              {
              //$('.SubBody').removeClass('d-none');
             // $('.SubbodyPart').html(data);
              //$('#SubbodyPart'+alt).html(data);
              }
          });

  });

  // var SubBodyPart = '<?php echo $detail['injuredAllDetailsBody'][0]['SUB_ID']; ?>';
  //  if(SubBodyPart !=''){
  //     var alt = '0';
  //     var SubBodyValue = $('#SubbodyPart'+alt).val();
  //     getSubBodyImage(SubBodyValue , alt);
  //  }

  // // Sub Body Part .
  
  // $(document).on('change' , '.SubbodyPart' , function(){
  //    var alt = $(this).attr('alt');
  //    var SubBodyValue = $('#SubbodyPart'+alt).val();
  //    getSubBodyImage(SubBodyValue , alt);
   
  //  });

  // // Image get

  //   function getSubBodyImage(SubBodyValue , alt){
  //    var url = "<?php echo BASE_URL() . "incident/BodyImageDetail" ?>";
  //    var data = {SubBodyValue:SubBodyValue, '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'};
  //    $.ajax({
  //             type : 'post',
  //             url : url,
  //             data: data,
  //             cache: false,
  //             success : function(data)
  //             {
                 
  //              $('.ImageHide').removeClass('d-none');
  //              //$('#partsImg'+alt).attr('src', data);
  //              $('.partsImg').attr('src', data);
  //             }
  //         });
   
  //  }


  $(document).on('change' , '.SubbodyPart' , function(){
     var alt = $(this).attr('alt');
     var SubBodyValue = $('#SubbodyPart'+alt).val();

     var url = "<?php echo BASE_URL() . "incident/BodyImageDetail" ?>";
     var data = {SubBodyValue:SubBodyValue, '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'};
      $.ajax({
              type : 'post',
              url : url,
              data: data,
              cache: false,
              success : function(data)
              {
                 
               $('.ImageHide').removeClass('d-none');
               $('#partsImg'+alt).attr('src', data);
               //$('.partsImg').attr('src', data);
              }
          });
   
   });

  
 // Datepicker

    $(document).on('focus',".datepick", function(){
    $(this).datepicker({
        dateFormat:"dd-mm-yy",
        changeMonth: true,
        changeYear: true,
        maxDate: "+0D",
        yearRange: "1900:+nn",
        onClose: function(dateText) {
          $("#investform").valid();
      } 
        
    });
  });

   
  // Summary Note

   $('#innvesticationSum').summernote({
    toolbar: [
       ['style', ['bold', 'italic', 'underline', 'clear']],
       ['font', ['strikethrough', 'superscript', 'subscript']],
       ['fontsize', ['fontsize']],
       ['color', ['color']],
       ['para', ['ul', 'ol', 'paragraph']],
       ['height', ['height']],
       ['fontname', ['fontname']],
       ['table', ['table']],
       ['insert', ['link', 'picture', 'video']],
     ],
       image: [
       ['image', ['resizeFull', 'resizeHalf', 'resizeQuarter', 'resizeNone']],
       ['float', ['floatLeft', 'floatRight', 'floatNone']],
       ['remove', ['removeMedia']]
     ],
       link: [
       ['link', ['linkDialogShow', 'unlink']]
     ],
       table: [
       ['add', ['addRowDown', 'addRowUp', 'addColLeft', 'addColRight']],
       ['delete', ['deleteRow', 'deleteCol', 'deleteTable']],
     ],
       fontNames: ['Arial', 'Arial Black', 'Comic Sans MS', 'Courier New']
 
  });

   // datepicker

   $("#eventDate").datepicker({
       autoclose: true,
       format: 'dd-mm-yyyy',
       orientation: 'bottom',
       endDate: new Date()
   });

   // time picker 

   $('#eventTime').clockpicker({
       align: 'left',
       autoclose: true,
       donetext: 'Done'
   });
 
 
    // Check All checkbox

    $('.checkAllClass').click(function(){
       var alt = $(this).attr('alt');
       $('.incidentClass').prop('checked', this.checked);
       });

    // save Process
      $(document).on('click', '#save', function(e) {
      $('#SUMBIT_PROCESS').val('1');
      if($('#MenusForm').valid()){
      $('#investform').submit();
        }
       });

      var SUMBIT_PROCESS = '<?php echo $detail['IncidentInvestigationData']['SUMBIT_PROCESS'];?>';
      var roleId = '<?php echo $_SESSION['userinfo']->USER_DESINATION_ID; ?>';
      var deptId = '<?php echo $_SESSION['emp_details']->EMP_DEPT_ID; ?>';
      var userDesg = '<?php echo $_SESSION['userinfo']->USER_TYPE_ID;?>';
      
      var locationId = '<?php echo $locid; ?>'; 
      //alert(deptId);
      
       if(SUMBIT_PROCESS == '1' && roleId == "26" && userDesg == "7"){
         $('.reviewed').removeClass('d-none');
         $('.Approvesubmit').removeClass('d-none');
         $('.row headingStylss').removeClass('d-none');
         $('#save').hide();
         $('#saved').hide();

       }
       if(SUMBIT_PROCESS == '4' && deptId == '1' && userDesg == "9"){
         $('.approved').removeClass('d-none');
         $('.Approvesubmit').removeClass('d-none');
         $('.row headingStylss').removeClass('d-none');
         $('#save').hide();
         $('#saved').hide();
       }
       if(locationId == '1' ){
         if(SUMBIT_PROCESS == '3' && roleId == "22" && userDesg == "8"){
         $('.verified').removeClass('d-none');
         $('.Approvesubmit').removeClass('d-none');
         $('.row headingStylss').removeClass('d-none');
         $('#save').hide();
         $('#saved').hide();
       }
      }
       else if(locationId == '2' ){
          // alert(1);
         if(SUMBIT_PROCESS == '3' && roleId == "18" && userDesg == "8"){
            // alert(2);
         $('.verified').removeClass('d-none');
         $('.Approvesubmit').removeClass('d-none');
         $('.row headingStylss').removeClass('d-none');
         $('#save').hide();
         $('#saved').hide();
       }
      }
        

       $('#review_save').on('click' , function(){
          $('#investformReview').submit();
       });



   
   // Save Draft All process .

    $('#saved').on('click' , function(){
      $('#SUMBIT_PROCESS').val('0');
      $('#investform').submit();
    });


    // Validation about Moblie 

    
   $(document).on('keydown', '.assetOwner', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z0-9]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.assetPlate', function(e) {
      var a = e.key;
      if (a.length == 1) return /[0-9]|&/i.test(a);
      return true;
   })  
   $(document).on('keydown', '.assetEstimate', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z0-9]|&/i.test(a);
      return true;
   })
   
   $(document).on('keydown', '.personEmpIds', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z0-9]|&/i.test(a);
      return true;
   })
   
  
   
   
   
   
   
   
   $(document).on('keydown', '.assetNameOfOperator', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.SupervisorempIds', function(e) {
      //injuredCompanyName1 alert(1);
      var a = e.key;
      if (a.length == 1) return /[A-Z0-9]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.injuredCompanyName', function(e) {
      //injuredCompanyName1 alert(1);
      var a = e.key;
      if (a.length == 1) return /[A-Z0-9]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.passportNo', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z0-9]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.injuredEmpName', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.jobTitle', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.citizenship', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.SupervisorempName', function(e) {
      var a = e.key;
      if (a.length == 1) return /[A-Z]|&/i.test(a);
      return true;
   })
   $(document).on('keydown', '.mobile', function(e) {
      var a = e.key;
      if (a.length == 1) return /[+0-9]|&/i.test(a);
      return true;
   })
    $(document).on('keydown', '.empMobile', function(e) {
      var a = e.key;
      if (a.length == 1) return /[+0-9]|&/i.test(a);  
      return true;
   })
    $(document).on('keydown', '.employeePhones', function(e) {
      var a = e.key;
      if (a.length == 1) return /[+0-9]|&/i.test(a);
      return true;
   })
    $(document).on('keydown', '.perMobile', function(e) {
      var a = e.key;
      if (a.length == 1) return /[+0-9]|&/i.test(a);
      return true;
   })

    $(document).on('keydown', '.age', function(e) {
      var a = e.key;
      if (a.length == 1) return /[0-9]|&/i.test(a);
      return true;
   })
    $(document).on('keydown', '.assetPhone', function(e) {
      var a = e.key;
      if (a.length == 1) return /[+0-9]|&/i.test(a);
      return true;
   })

    
    // AttachedDetal file Remove .

    $(document).on('click','.remove',function(){
        $(this).hide();
        $(this).parent().children('.existing_file').hide();
        $(this).parent().children('[type="file"]').show();
        $(this).parents('tr').find('.AttachedDetal').html('<td style="color:red">This field is required</td>');

    });

    // Root file Remove

    $(document).on('click','.remove1',function(){
        $(this).hide();
        $(this).parent().children('.existing_file').hide();
        $(this).parent().children('[type="file"]').show();
        $(this).parents('div').find('.rootCauseAnly').html('<td style="color:red">This field is required</td>');

    });
    
    
    
    $()


    $(document).on('click' , '.AtarPageInsert' , function(){
     var investId = '<?php echo $id; ?>';
     var url = "<?php echo BASE_URL() . "incident/SendToATARDetails" ?>";
     var data = {investId:investId, '<?php echo $this->security->get_csrf_token_name(); ?>': '<?php echo $this->security->get_csrf_hash(); ?>'};

     $.ajax({
              type : 'post',
              url : url,
              data: data,
              cache: false,
              success : function(data)
              {
              
              window.location.reload('Incident/');
              }
          });

     
    });

    $('#specificLocation').on('change' , function(){
           var specificLocation = $(this).val();
           if(specificLocation == '-1'){
               $('#specificlocother').removeClass('d-none');
           }
           else{
               $('#specificlocother').addClass('d-none');
           }
    });

    // Classification Checked details

    <?php if(isset($checkClassify)) {

    foreach ($checkClassify as $key => $value) { ?>

     var checkValues = '<?php echo $value; ?>';

     $('input[name="CLASSFICATION_MST_ID['+checkValues+']"]').prop('checked', true);

    
    <?php  } } ?>

   
   });
</script>

