<!-- page content -->
			<div class="right_col" role="main">
				<div class="">
					<div class="page-title">
						<div class="title_left">
							<h3><small></small></h3>
						</div>

						<div class="title_right">
							
						</div>
					</div>
					<div class="clearfix"></div>
					<div class="row">
						<div class="col-md-12 col-sm-12 ">
							<div class="x_panel">
								<div class="x_title">
									<h2>Thêm mới / Chỉnh sửa</h2>
									<div class="clearfix"></div>
								</div>
								<div class="x_content">
									<?php if (!empty($lbl_error_msg)): ?>
										<div class="alert alert-danger"><?php echo $lbl_error_msg; ?></div>
									<?php endif; ?>
									<br />
									<form name='form_main' method="post" action="<?php echo $link_page; ?>" enctype="multipart/form-data">
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Tên thương hiệu <span class="required">*</span></label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_ccat_products" value="<?php echo htmlspecialchars($txt_ccat_products); ?>" required="required" placeholder="VD: KGT, Grano, Cetex, Demex, Joinbond..." class="form-control" onkeyup="document.getElementById('txt_ccode').value = locdau(this.value);">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Code (Slug) <span class="required">*</span></label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" id="txt_ccode" name="txt_ccode" value="<?php echo htmlspecialchars($txt_ccode); ?>" placeholder="VD: kgt, grano, cetex..." class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Chỉ mục </label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_cindex" value="<?php echo htmlspecialchars($txt_cindex); ?>" placeholder="1, 2, 3..." class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Mô tả ngắn </label>
											<div class="col-md-8 col-sm-8 ">
												<textarea name="txt_cnote" rows="3" class="form-control" placeholder="Mô tả ngắn về thương hiệu / dòng keo..."><?php echo htmlspecialchars($txt_cnote); ?></textarea>
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Logo hãng <br><span style="color:#64748B;font-size:11px;">(PNG/JPG, nền trong suốt, VD: 320x120)</span></label>
											<div class="col-md-8 col-sm-8 ">
												<input name="txt_cthumb_img" type="file" id="txt_cthumb_img" value ="" size="25" style="width:400px;"/>
												 <br>
												 <?php if($txt_cthumb_img != ''): ?>
												 <img style="margin-top:10px;max-height:80px;max-width:220px;object-fit:contain;border:1px solid #e2e8f0;padding:6px;border-radius:8px;background:#faf8f7;" src="<?php echo $fr_img.'upload/images_product/brand/'.$txt_cthumb_img; ?>"/>
												 <?php endif; ?>
											</div>
										</div>

										<div class="mt-4">
											<?php $this->load->view('modules/mod_seo_box', array(
												'seo_meta'          => isset($seo_meta) ? $seo_meta : array(),
												'seo_schema_preset' => 'collection',
												'seo_box_id'        => 'brand_' . (int)$nid,
												'seo_box_note'      => 'Áp dụng cho trang lọc sản phẩm theo thương hiệu <code>/san-pham/thuong-hieu/' . htmlspecialchars((string)$txt_ccode, ENT_QUOTES, 'UTF-8') . '</code>.',
											)); ?>
										</div>
										
										<div class="ln_solid"></div>
										<div class="item form-group">
											<div class="col-md-8 col-sm-8 offset-md-2">
												<button type="button" class="btn btn-primary" name="btn_submit" value ="<?php echo $btn_update; ?>" 
													onclick ="js_SetSubmitButtonClick(this.form, this.name);">Xác nhận</button>
												<button class="btn btn-danger" type="button" name="btn_cancel" value ="<?php echo $btn_cancel; ?>" 
													onclick ="location.href='<?php echo $link_cancel; ?> '">Quay về</button>
											</div>
										</div>
										<input name="hidden_nid" type="hidden" value = "<?php echo $nid; ?>"  />
										  <input name="hidden_event" type="hidden" value = "<?php echo $event; ?>"  />
										  <input type="hidden" name="hidden_button"  value = "" />
										  <input name="hidden_image_old" type="hidden" value = "<?php echo $txt_cthumb_img; ?>"  />
									</form>
								</div>
							</div>
						</div>
					</div>

					
				</div>
			</div>
			<!-- /page content -->