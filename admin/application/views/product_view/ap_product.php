<!-- page content -->
<style>
.ajax-loader {
  visibility: hidden;
  background-color: rgba(0,0,0,0.5);
  position: fixed;
  z-index: +100 !important;
  width: 100%;
  height:100%;
  top: 0;
  left: 0;
  text-align: center;
}
.ajax-loader p {
	font-size:20px !important;
	position: absolute;
	top: 45%;
	color: #fff;
	width:100%;
	text-align:center;
    letter-spacing: 3px;	
}
.ajax-loader p .fa {
	font-size:30px !important;
}
</style>
<div class="ajax-loader">
	<p><i class="fa fa-spinner fa-spin fa-3x"></i><br> <em>Waiting...</em></p>
</div>
			<div class="right_col" role="main">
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
										<ul class="nav nav-tabs bar_tabs" id="myTab" role="tablist">
										  <li class="nav-item">
											<a class="nav-link active" id="home-tab" data-toggle="tab" href="#tab1" role="tab" aria-controls="home" aria-selected="true">Thông tin cơ bản</a>
										  </li>
										  <li class="nav-item">
											<a class="nav-link" id="profile-tab" data-toggle="tab" href="#tab2" role="tab" aria-controls="profile" aria-selected="false">Nội dung bài viết</a>
										  </li>
										  <li class="nav-item">
											<a class="nav-link" id="contact-tab" data-toggle="tab" href="#tab3" role="tab" aria-controls="contact" aria-selected="false">Hình ảnh đại diện</a>
										  </li>
										  <li class="nav-item">
											<a class="nav-link" id="extra-tab" data-toggle="tab" href="#tab4" role="tab" aria-controls="extra" aria-selected="false">Phân loại, Thông số &amp; Video</a>
										  </li>
										  <li class="nav-item">
											<a class="nav-link" id="seo-tab" data-toggle="tab" href="#tab5" role="tab" aria-controls="seo" aria-selected="false"><i class="fa fa-search"></i> SEO &amp; Schema</a>
										  </li>

										</ul>
										
										<div class="tab-content" id="myTabContent">
										  <div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="home-tab">
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Tên <span class="required">*</span></label>
												<div class="col-md-8 col-sm-8 ">
													<input type="text" name="txt_cproducts" value='<?php echo $txt_cproducts; ?>' required="required" class="form-control" onkeyup="document.getElementById('txt_ccode').value = locdau(this.value);checkTitleSEO(this.value,'title');">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Code <span class="required">*</span></label>
												<div class="col-md-8 col-sm-8 ">
													<input type="text" id="txt_ccode" name="txt_ccode" value="<?php echo $txt_ccode; ?>" placeholder="" class="form-control ">
												</div>
											</div>
											<div class="item form-group" style="display:none;">
												<label class="col-form-label col-md-2 col-sm-3 label-align">Phân loại</label>
												<div class="col-md-8 col-sm-6 ">
													<select class="form-control " name="cbo_nid_material_products" id="cbo_nid_material_products" >
														<option value="">-- Chọn phân loại --</option>
														<?php foreach($material_product_view as $data): ?>	
														<option <?php if($data['nid'] == $cbo_nid_material_products){echo 'selected="selected"';} ?> value="<?php echo $data['nid'] ?>"><?php echo $data['cmaterial_products'] ?></option>
														<?php endforeach; ?>
													 </select>
												</div>	
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-3 label-align">Nhóm</label>
												<div class="col-md-8 col-sm-6 ">
													<div id="cnid_cat_products">
													<?php echo $gencbo_cat_product_list; ?>
													</div>	
												</div>	
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-3 label-align">Thương hiệu</label>
												<div class="col-md-8 col-sm-6 ">
													<select class="form-control" name="cbo_nid_brand_products" id="cbo_nid_brand_products">
														<option value="">-- Chọn thương hiệu --</option>
														<?php if (!empty($brand_product_view)): foreach ($brand_product_view as $br): ?>
															<option value="<?php echo (int)$br['nid']; ?>" <?php if ((string)$cbo_nid_brand_products === (string)$br['nid']) echo 'selected="selected"'; ?>>
																<?php echo htmlspecialchars($br['cbrand_products']); ?>
															</option>
														<?php endforeach; endif; ?>
													</select>
												</div>
											</div>
											<?php
											$selected_areas = !empty($cproduct_areas) ? array_map('trim', explode(',', (string)$cproduct_areas)) : array();
											?>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-3 label-align">Khu vực sử dụng</label>
												<div class="col-md-8 col-sm-8" style="padding-top:7px;">
													<?php if (!empty($product_areas_list)): foreach ($product_areas_list as $ar): ?>
														<label style="margin-right:18px;font-weight:600;cursor:pointer;">
															<input type="checkbox" name="chk_product_areas[]" value="<?php echo htmlspecialchars($ar['ccode']); ?>" <?php echo in_array($ar['ccode'], $selected_areas, true) ? 'checked' : ''; ?>>
															<?php echo htmlspecialchars($ar['cname']); ?>
														</label>
													<?php endforeach; endif; ?>
													<div style="font-size:12px;color:#64748B;margin-top:4px;">Dùng cho bộ lọc URL <code>/san-pham/khu-vuc/{slug}</code>. Có thể tạo thêm khu vực mới tại <b>Quản Lý Module</b> (mã <code>product_area</code>).</div>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Mã SKU</label>
												<div class="col-md-4 col-sm-4 ">
													<input type="text" name="ccode_product" value="<?php echo htmlspecialchars((string)$ccode_product); ?>" placeholder="VD: #BASC-1, KGT-400G" class="form-control ">
												</div>
												<label class="col-form-label col-md-2 col-sm-2 label-align">Quy cách ngắn</label>
												<div class="col-md-2 col-sm-2 ">
													<input type="text" name="pextra_unit_short" value="<?php echo htmlspecialchars((string)($product_extra['unit_short'] ?? '')); ?>" placeholder="VD: 400ml, 400g, cái" class="form-control ">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Chỉ mục </label>
												<div class="col-md-8 col-sm-8 ">
													<input type="text" name="txt_cindex" value="<?php echo $txt_cindex; ?>" placeholder="" class="form-control ">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Giá gốc</label>
												<div class="col-md-8 col-sm-8 ">
													<input type="text" name="fprice" value="<?php echo $txt_fprice; ?>" placeholder="" class="form-control ">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Giá giảm</label>
												<div class="col-md-8 col-sm-8 ">
													<input type="text" name="txt_fprice_sale" value="<?php echo $txt_fprice_sale; ?>" placeholder="" class="form-control ">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Huy hiệu / Badge </label>
												<div class="col-md-8 col-sm-8 ">
													<input type="text" name="txt_ctag" value="<?php echo $txt_ctag; ?>" placeholder="VD: Bán chạy #1, Chống thấm, Ánh kim sang trọng... (Hiển thị góc ảnh SP)" class="form-control ">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Mô tả FB </label>
												<div class="col-md-8 col-sm-8 ">
													<textarea class="form-control" id="" name="fb_cdescription" style="height:180px;" onkeyup="checkTitleSEO(this.value,'desc');"><?php echo $fb_cdescription; ?></textarea>
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="profile-tab">
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Mô tả </label>
												<div class="col-md-8 col-sm-8 ">
													<textarea class="form-control" id="editor1" name="txt_cdescription"><?php echo $txt_cdescription; ?></textarea>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Chi tiết </label>
												<div class="col-md-8 col-sm-8 ">
													<textarea class="form-control" id="editor2" name="txt_cdetail"><?php echo $txt_cdetail; ?></textarea>
													<small style="color:#64748B;">Hỗ trợ chèn ảnh, bảng biểu và tự động nhúng video khi dán link YouTube / YouTube Shorts / TikTok trên 1 dòng riêng (hoặc dán mã iframe qua nút Nguồn/Source).</small>
												</div>	
											</div>
										</div>
										<div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="profile-tab">
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align"></label>
												<div class="col-md-8 col-sm-8 text-danger">
													<em>* Lưu ý: để tránh phát sinh lỗi không mong muốn vui lòng:<br>- Nhập size < 2MB<br>- Kích thước hình vuông dài rộng tối đa 2000x2000<br>- Tên file ảnh không dấu.</em>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Image <br><span style="color:red;">(1000x1000)</span></label>
												<div class="col-md-8 col-sm-8 ">
													<input name="txt_cimage" type="file" id="txt_cimage" value ="" size="25" style="width:400px;"/>
													 <br>
													 <?php if($txt_cimage != ''): ?>
													 <img style="margin-top:10px" width="200" src="<?php echo $fr_img.'upload/images_product/full_images/'.$txt_cimage; ?>"/>
													 <?php endif; ?>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Image FB <br><span style="color:red;">(600x315)</span></label>
												<div class="col-md-8 col-sm-8 ">
													<input name="cproduct_fb" type="file" id="cproduct_fb" value ="" size="25" style="width:400px;"/>
													 <br>
													 <?php if($cproduct_fb != ''): ?>
													 <img style="margin-top:10px" width="200" src="<?php echo $fr_img.'upload/images_product/fb/'.$cproduct_fb; ?>"/>
													 <?php endif; ?>
												</div>
											</div>
										</div>
										<?php
										$pe = !empty($product_extra) && is_array($product_extra) ? $product_extra : array();
										$pe_colors_txt = '';
										if (!empty($pe['colors']) && is_array($pe['colors'])) {
											$clines = array();
											foreach ($pe['colors'] as $c_it) {
												if (!empty($c_it['name'])) $clines[] = $c_it['name'] . '|' . (!empty($c_it['hex']) ? $c_it['hex'] : '#E2E8F0');
											}
											$pe_colors_txt = implode("\n", $clines);
										}
										$pe_area_vars_txt = !empty($pe['area_variants']) && is_array($pe['area_variants']) ? implode("\n", $pe['area_variants']) : '';
										$pe_specs_txt = '';
										if (!empty($pe['specs']) && is_array($pe['specs'])) {
											$slines = array();
											foreach ($pe['specs'] as $s_it) {
												if (!empty($s_it['label'])) $slines[] = $s_it['label'] . '|' . ($s_it['value'] ?? '');
											}
											$pe_specs_txt = implode("\n", $slines);
										}
										$pe_suitable_txt = !empty($pe['suitable_for']) && is_array($pe['suitable_for']) ? implode("\n", $pe['suitable_for']) : '';
										$pe_why_items = !empty($pe['why_items']) && is_array($pe['why_items']) ? $pe['why_items'] : array();
										$pe_videos_txt = !empty($pe['video_links']) && is_array($pe['video_links']) ? implode("\n", $pe['video_links']) : '';
										$pe_faqs_txt = '';
										if (!empty($pe['faqs']) && is_array($pe['faqs'])) {
											$flines = array();
											foreach ($pe['faqs'] as $f_it) {
												if (!empty($f_it['q'])) $flines[] = $f_it['q'] . '|' . ($f_it['a'] ?? '');
											}
											$pe_faqs_txt = implode("\n", $flines);
										}
										?>
										<div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="extra-tab">
											<div class="alert alert-info" style="margin-bottom:18px;">
												<strong>Lưu ý:</strong> Phân loại <b>Màu sắc</b> và <b>Nơi sử dụng</b> chỉ hiển thị trên giao diện chi tiết sản phẩm khi bạn điền dữ liệu bên dưới (nếu để trống sẽ tự động ẩn).
											</div>

											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Phân loại Màu sắc</label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" name="pextra_colors" rows="4" placeholder="Mỗi dòng 1 màu dạng: Tên màu|#MãHex&#10;VD:&#10;Trắng sứ|#F7F7F4&#10;Xám khói|#9AA0A8&#10;Đen|#1E1F22"><?php echo htmlspecialchars($pe_colors_txt); ?></textarea>
												</div>
											</div>

											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Phân loại Nơi sử dụng</label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" name="pextra_area_variants" rows="3" placeholder="Mỗi dòng 1 lựa chọn hiển thị trên trang chi tiết SP.&#10;VD:&#10;Trong nhà&#10;Ngoài trời&#10;Cả hai"><?php echo htmlspecialchars($pe_area_vars_txt); ?></textarea>
												</div>
											</div>

											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Ghi chú giá sỉ / đại lý</label>
												<div class="col-md-8 col-sm-8">
													<input type="text" class="form-control" name="pextra_wholesale_note" value="<?php echo htmlspecialchars((string)($pe['wholesale_note'] ?? '')); ?>" placeholder="VD: Mua từ 10 chai: giá đại lý">
												</div>
											</div>

											<hr>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Thông số kỹ thuật</label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" name="pextra_specs" rows="6" placeholder="Mỗi dòng dạng: Tên thông số|Giá trị&#10;VD:&#10;Thương hiệu|BASE&#10;Dung tích|400ml&#10;Thành phần|2 thành phần A+B&#10;Định mức|12–18 m² / chai&#10;Thời gian khô bề mặt|2–3 giờ&#10;Độ rộng ron phù hợp|1.5–5 mm"><?php echo htmlspecialchars($pe_specs_txt); ?></textarea>
												</div>
											</div>

											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Phù hợp sử dụng (Tags)</label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" name="pextra_suitable_for" rows="4" placeholder="Mỗi dòng 1 khu vực (hiển thị dạng badge dưới bảng thông số)&#10;VD:&#10;Nhà tắm, toilet&#10;Bếp&#10;Sàn &amp; tường ốp lát&#10;Hồ bơi&#10;Sân thượng, ngoài trời"><?php echo htmlspecialchars($pe_suitable_txt); ?></textarea>
												</div>
											</div>

											<hr>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Mô tả phụ "Vì sao chọn SP"</label>
												<div class="col-md-8 col-sm-8">
													<input type="text" class="form-control" name="pextra_why_subtitle" value="<?php echo htmlspecialchars((string)($pe['why_subtitle'] ?? '')); ?>" placeholder="VD: Keo chít mạch epoxy thế hệ mới cho sàn, tường, nhà tắm và hồ bơi">
												</div>
											</div>

											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">4 Điểm nổi bật sản phẩm</label>
												<div class="col-md-8 col-sm-8">
													<?php for ($wi = 0; $wi < 4; $wi++):
														$cur_w = isset($pe_why_items[$wi]) ? $pe_why_items[$wi] : array('icon' => '', 'title' => '', 'desc' => '');
													?>
													<div class="row" style="margin-bottom:8px;">
														<div class="col-md-3">
															<input type="text" class="form-control" name="pextra_why_icon[]" value="<?php echo htmlspecialchars((string)($cur_w['icon'] ?? '')); ?>" placeholder="Icon (vd: fa-droplet)">
														</div>
														<div class="col-md-4">
															<input type="text" class="form-control" name="pextra_why_title[]" value="<?php echo htmlspecialchars((string)($cur_w['title'] ?? '')); ?>" placeholder="Tiêu đề thẻ <?php echo $wi + 1; ?>">
														</div>
														<div class="col-md-5">
															<input type="text" class="form-control" name="pextra_why_desc[]" value="<?php echo htmlspecialchars((string)($cur_w['desc'] ?? '')); ?>" placeholder="Mô tả ngắn thẻ <?php echo $wi + 1; ?>">
														</div>
													</div>
													<?php endfor; ?>
												</div>
											</div>

											<hr>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Video YouTube / TikTok</label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" name="pextra_video_links" rows="3" placeholder="Dán link YouTube, YouTube Shorts hoặc TikTok (mỗi dòng 1 link) để tự động nhúng trong phần Mô tả sản phẩm"><?php echo htmlspecialchars($pe_videos_txt); ?></textarea>
												</div>
											</div>

											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">ID Dụng cụ đi kèm</label>
												<div class="col-md-8 col-sm-8">
													<input type="text" class="form-control" name="pextra_related_tool_ids" value="<?php echo htmlspecialchars((string)($pe['related_tool_ids'] ?? '')); ?>" placeholder="VD: 4,5,6,8 (để trống tự lấy 4 dụng cụ nổi bật)">
												</div>
											</div>

											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">FAQ riêng sản phẩm</label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" name="pextra_faqs" rows="4" placeholder="Mỗi dòng dạng: Câu hỏi|Câu trả lời (để trống sẽ tự lấy bộ FAQ chung)"><?php echo htmlspecialchars($pe_faqs_txt); ?></textarea>
												</div>
											</div>
										</div>
										<div class="tab-pane fade" id="tab5" role="tabpanel" aria-labelledby="seo-tab" style="padding-top:15px;">
											<?php $this->load->view('modules/mod_seo_box', array(
												'seo_meta'          => isset($seo_meta) ? $seo_meta : array(),
												'seo_schema_preset' => 'product',
												'seo_box_id'        => 'product_' . (int)$nid,
												'seo_box_note'      => 'Áp dụng cho trang chi tiết sản phẩm <code>/san-pham/' . htmlspecialchars((string)$txt_ccode, ENT_QUOTES, 'UTF-8') . '</code>. Nếu sản phẩm ngừng kinh doanh, đổi Meta Robots thành <code>NOINDEX, FOLLOW</code> hoặc đổi Canonical về sản phẩm thay thế.',
											)); ?>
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
									  <input name="hidden_image_old" type="hidden" value = "<?php echo $txt_cimage; ?>"  />
									  <input name="hidden_image_old_resize" type="hidden" value = "<?php echo $txt_cimage_resize; ?>"  />
									  <input type="hidden" name="hidden_button"  value = "" />

									</form>
								</div>
							</div>
						</div>
					</div>

					
				</div>
			</div>
			<!-- /page content -->


<script src="https://code.jquery.com/jquery-latest.min.js"></script>				
<script type="text/javascript" >
	
$(document).ready(function() {

   	//Default Action
   
   	$(".tab_content").hide(); //Hide all content
   
   	$("ul.tabs li:first").addClass("active").show(); //Activate first tab
   
   	$(".tab_content:first").show(); //Show first tab content
   
   	
   
   	//On Click Event
   
   	$("ul.tabs li").click(function() {
   
   	
   
   		$("ul.tabs li").removeClass("active"); //Remove any "active" class
   
   		$(this).addClass("active"); //Add "active" class to selected tab
   
   		$(".tab_content").hide(); //Hide all tab content
   
   		var activeTab = $(this).find("a").attr("href"); //Find the rel attribute value to identify the active tab + content
   
   		$(activeTab).fadeIn(); //Fade in the active content
   
   		return false;
   
   	});
   
   
   
   });

   function js_SetSubmitButtonClick(obj_form, btn_name) 
   	{
   		obj_form.hidden_button_click.value = btn_name;
   		obj_form.submit();		
   	}	
   $('#cbo_nid_material_products').change(function() {
   	_nid_cat =this.value;
	
   	$("#cnid_cat_products").html('loading...');
    	$.post("<?php echo base_url().'index.php/Do_product/ajax_get_product_cat/'?>", { nid_cat: _nid_cat},
     	function(data) {
   		$("#cnid_cat_products").html(data);
     	});
   });
   load_cat();
   function load_cat()
   {
   	if ($("#cbo_nid_cat_products").length > 0 && $("#cbo_nid_cat_products option").length > 1) {
   		return;
   	}
   	_nid_sec ='<?php echo $cbo_nid_material_products?>';
   	_nid_cat='<?php echo $cbo_nid_cat_products?>';
   	if(_nid_cat !='')
   	{
   		$.post("<?php echo base_url().'index.php/do_product/ajax_get_product_cat_select/'?>", { nid_cat: _nid_sec,nid_cat_select:_nid_cat},
   		function(data) {
   		
   			$("#cnid_cat_products").html(data);
   		});
   	}
   }
   
   $('#cbo_province').change(function() {
   	_nid_province =this.value;
	
   	$("#div_district").html('loading...');
    	$.post("<?php echo base_url().'index.php/Do_product/ajax_get_district/'?>", { nid_province: _nid_province},
     	function(data) {
   		$("#div_district").html(data);
     	});
   });
  
   load_district();
   function load_district()
   {
   	_nid_province ='<?php echo $cbo_province?>';
   	_nid_district='<?php echo $cbo_district?>';
   	if(_nid_district !='')
   	{
   		$.post("<?php echo base_url().'index.php/do_product/ajax_get_district_select/'?>", { nid_province: _nid_province,nid_district:_nid_district},
   		function(data) {
   			$("#div_district").html(data);
   		});
   	}
   }
   
</script>