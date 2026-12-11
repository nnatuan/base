<!-- page content -->
<form name="frm_main" method="post" action="<?php echo $link_page; ?>" onsubmit="if(!this.hidden_button.value){this.hidden_button.value='btn_filter';}"> 
        <div class="right_col" role="main">
          <div class="">
            <div class="page-title cb">
              <div class="title_left">
                <h3><small></small></h3>
              </div>

              <div class="title_right text-right">

              </div>
            </div>

            <div class="clearfix"></div>

            <div class="row">
              <div class="col-md-12 col-sm-12 ">
                <div class="x_panel">
                  <div class="x_title">
                    <h2>QUẢN LÝ CẤU HÌNH</h2>
                    <ul class="nav navbar-right panel_toolbox">
                      <li>
                        <input name="btn_header_add" type="button" class="btn btn-primary btn-sm" value="Thêm mới" onclick="location.href='<?php echo base_url(); ?>index.php/do_config/f_add';"/>
                      </li>
                      <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                      </li>
                     
                    </ul>
                    <div class="clearfix"></div>
                  </div>
                  <div class="x_content">
                      <div class="row">
                          <div class="col-sm-12">
                            <div class="card-box table-responsive">
							<table id="datatable" class="table table-striped table-bordered" style="width:100%">
							  <thead>
								<tr>
								 <th class="text-center" style="width:70px;">#</th>
								 <th style="width:250px;"><?php echo $lbl_cname;?></th>
								 <th><?php echo $lbl_cvalue;?></th>
								 <th style="width:140px;"><?php echo $lbl_cnote;?></th>
								 <th style="width:110px;"><?php echo $lbl_date01 ?></th>
								 <th style="width:110px;">Ngày sửa</th>
							  </tr>
							  </thead>
								<tbody>
								<tr class="filter">
									<td class="text-center">
										<input name="btn_filter" type="button" class="btn btn-info btn-sm" value="<?php echo !empty($btn_filter) ? $btn_filter : 'Lọc'; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);"/>
									</td>
									<td>
										<input name="txtf_cname" type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars($txtf_cname); ?>" id="txtf_cname" placeholder="Tìm tên/mã..."/>
									</td>
									<td>
										<input name="txtf_cvalue" type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars($txtf_cvalue); ?>" id="txtf_cvalue" placeholder="Tìm giá trị..."/>
									</td>
									<td>
										<input name="txtf_cnote" type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars($txtf_cnote); ?>" id="txtf_cnote" placeholder="Tìm ghi chú..."/>
									</td>
									<td>
										<input name="txtf_ddate01" type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars($txtf_ddate01); ?>" id="txtf_ddate01" placeholder="YYYY-MM-DD"/>
									</td>
									<td>&nbsp;</td>
								</tr>
								<?php 
								if(!empty($data_view)) {
									$i = ($txt_current_page - 1) * $txt_row_per_page + 1; 
									foreach($data_view as $data) {
								?>
							  <tr>
								 <td class="text-center"><?php echo $i; ?></td>
								 <td class="text-left">
									<a href="<?php echo base_url() . 'index.php/do_config/f_edit/' . $data['nid']; ?>" style="font-weight:600;color:#0056b3;"><?php echo Fview_text($data['cname']); ?></a>
									<?php if(!empty($data['ccode'])): ?>
										<div style="font-size:11px;color:#888;font-family:monospace;margin-top:2px;">[<?php echo htmlspecialchars($data['ccode']); ?>]</div>
									<?php endif; ?>
								 </td>   
								 <td><?php echo Fview_text($data['cvalue']); ?></td>					 
								 <td><?php if(strlen($data['cnote'])>35) echo Fview_text(substr($data['cnote'],0,35)).'...';else  echo Fview_text($data['cnote']); ?></td>
								 <td><?php echo Fview_date($data['ddate01']); ?></td>
								 <td><?php echo Fview_date($data['ddate02']); ?></td>
							  </tr>
								<?php $i++;} 
								} else { ?>
							  <tr>
								 <td colspan="6" class="text-center text-muted" style="padding: 20px;">Không tìm thấy bản ghi cấu hình nào phù hợp với bộ lọc.</td>
							  </tr>
								<?php } ?>
							  </tbody>
							</table>
							
							<table class="table table-filter" cellspacing="1">
								<tr>						
									<td class="d-flex">	
												
									</td>
									
									<td>
										<div class="d-flex justify-content-end align-items-center">	
											<label class="mg0"><?php echo $lbl_rows_per_page; ?>:</label>&nbsp;
											
											<input class="form-control" name="txt_row_per_page" type="text" size="5" value="<?php echo $txt_row_per_page; ?>"
													style="text-align:center;height:31px;width:80px;" />&nbsp;
											
											<input name="btn_row_per_page" type="button" value="<?php echo $btn_choose; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);" class="btn btn-info btn-sm"/>
										</div>
									</td>
									
									<td>
										<div class="d-flex justify-content-end align-items-center">		
											<?php if($txt_current_page > 1): ?>
											<input class="btn btn-secondary btn-sm" name="btn_previous" type="button" value="<<" 
												onclick="js_SetSubmitButtonClick(this.form,'btn_previous');"/>&nbsp;	
											<?php endif; ?>
											
											<label class="mg0"><?php echo $txt_current_page . ' / ' . $txt_total_page; ?></label>&nbsp;
											
											<?php if($txt_current_page < $txt_total_page): ?>
											<input class="btn btn-secondary btn-sm" name="btn_next" type="button" value=">>" 
												onclick="js_SetSubmitButtonClick(this.form,'btn_next');"/>&nbsp;
											<?php endif ?>
													
											<input class="form-control" name="txt_current_page" type="text" value="<?php echo $txt_current_page ; ?>"
												style="text-align:center;height:31px;width:50px;" size="5" />&nbsp;
												   
											<input name="btn_page_number" type="button" value="<?php echo $btn_choose; ?>" onclick="js_SetSubmitButtonClick(this.form,this.name);" class="btn btn-info btn-sm" />
										</div>	
									</td>
								</tr>					
							</table>
						  </div>
						  </div>
					  </div>
					</div>
                </div>
              </div>

			</div>
          </div>
        </div>
		<input type="hidden" name="hidden_button"  id="hidden_button"/>	
		</form>
        <!-- /page content -->