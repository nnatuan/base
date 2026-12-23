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
									<br />
									<form name='form_main' method="post" action="<?php echo $link_page; ?>" enctype="multipart/form-data">
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Tiêu đề <span class="required">*</span></label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_cbanner_images" value="<?php echo $txt_cbanner_images; ?>" required="required" class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Link </label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_ccode" value="<?php echo $txt_ccode; ?>" placeholder="Badge / Nhãn nhỏ trên banner" class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Nút CTA 1 (Chính)</label>
											<div class="col-md-4 col-sm-4 ">
												<input type="text" name="txt_btn1_text" value="<?php echo htmlspecialchars(isset($txt_btn1_text) ? $txt_btn1_text : '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Chữ nút 1 (VD: Mua Keo Ngay)" class="form-control">
											</div>
											<div class="col-md-4 col-sm-4 ">
												<input type="text" name="txt_btn1_link" value="<?php echo htmlspecialchars(isset($txt_btn1_link) ? $txt_btn1_link : '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="URL nút 1 (VD: /san-pham, /dich-vu, https://...)" class="form-control">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Nút CTA 2 (Phụ)</label>
											<div class="col-md-4 col-sm-4 ">
												<input type="text" name="txt_btn2_text" value="<?php echo htmlspecialchars(isset($txt_btn2_text) ? $txt_btn2_text : '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Chữ nút 2 (VD: Đặt Lịch Khảo Sát)" class="form-control">
											</div>
											<div class="col-md-4 col-sm-4 ">
												<input type="text" name="txt_btn2_link" value="<?php echo htmlspecialchars(isset($txt_btn2_link) ? $txt_btn2_link : '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="URL nút 2 (VD: #bao-gia, /lien-he, tel:0909688810)" class="form-control">
											</div>
										</div>
										<div class="item form-group">
											<div class="col-md-8 col-sm-8 offset-md-2">
												<small class="text-muted">Mẹo: Có thể nhập đường dẫn ngắn như <code>/san-pham</code>, <code>/dich-vu</code>, <code>/lien-he</code>, <code>#bao-gia</code> hoặc link đầy đủ <code>https://...</code>. Để trống cả Chữ và URL nếu muốn ẩn nút.</small>
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Chỉ mục </label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_cindex" value="<?php echo $txt_cindex; ?>" placeholder="" class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Nội dung </label>
											<div class="col-md-8 col-sm-8 ">
												<textarea class="form-control" id="editor1" name="txt_cnote"><?php echo $txt_cnote; ?></textarea>
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Image <br><span style="color:red;">(1920x680 &bull; JPG, PNG, WebP)</span></label>
											<div class="col-md-8 col-sm-8 ">
												<input name="txt_cthumb_img" type="file" id="txt_cimage" accept="image/*,.webp" value ="" size="25" style="width:400px;"/>
												 <br>
												 <?php if($txt_cthumb_img != ''): ?>
												 <img style="margin-top:10px" width="200" src="<?php echo $fr_img.'upload/banner/'.$txt_cthumb_img; ?>"/>
												 <?php endif; ?>
											</div>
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