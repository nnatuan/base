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
											<label class="col-form-label col-md-2 col-sm-2 label-align">Nhóm</label>
											<div class="col-md-8 col-sm-8 ">
												<?php echo $gencbo_cat_news_list; ?>
											</div>	
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Tiêu đề <span class="required">*</span></label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_ctitle" value='<?php echo $txt_ctitle; ?>' required="required" class="form-control " onkeyup="document.getElementById('txt_ccode').value = locdau(this.value);">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Code <span class="required">*</span></label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" id="txt_ccode" name="txt_ccode" value="<?php echo $txt_ccode; ?>" placeholder="" class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Chỉ mục </label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_cindex" value="<?php echo $txt_cindex; ?>" placeholder="" class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Chuyên mục / Nhãn ngắn</label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_cauthor" value="<?php echo htmlspecialchars(!empty($txt_cauthor) ? $txt_cauthor : ''); ?>" placeholder="Tin tức: Hướng dẫn thi công, So sánh vật tư, Kinh nghiệm chọn màu... | Dịch vụ: Nhà mới, Cải tạo ron cũ..." class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Tags / Khu vực</label>
											<div class="col-md-8 col-sm-8 ">
												<input type="text" name="txt_ctag" value="<?php echo htmlspecialchars(!empty($txt_ctag) ? $txt_ctag : ''); ?>" placeholder="Cách nhau bằng dấu phẩy (VD: Nhà tắm, Toilet, Phòng bếp)" class="form-control ">
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Mô tả </label>
											<div class="col-md-8 col-sm-8 ">
												<textarea class="form-control" id="editor1" name="txt_cshort_content"><?php echo $txt_cshort_content; ?></textarea>
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Nội dung </label>
											<div class="col-md-8 col-sm-8 ">
												<textarea class="form-control" id="editor2" name="txt_ccontent"><?php echo $txt_ccontent; ?></textarea>
												<div class="alert alert-light border mt-2 mb-0 py-2 px-3 small text-muted">
													<strong><i class="fa fa-magic text-info"></i> Chèn khối Reusable trong bài Tin tức:</strong>
													&bull; Gợi ý sản phẩm: <code>[product id="1"]</code> (thay số bằng ID sản phẩm)
													&bull; Khối CTA dịch vụ: <code>[service_cta]</code>
													&bull; Khung Mẹo thợ BASE: <code>[tip title="Mẹo từ thợ BASE"]Nội dung mẹo...[/tip]</code>
													<br><em>Gợi ý:</em> Nhập thẻ (Tags) cách nhau dấu phẩy ở ô <strong>Tags / Khu vực</strong> để tự tạo link <code>/tin-tuc/tag/{slug}</code> và tự động gợi ý <strong>Bài viết liên quan theo Tag</strong>.
												</div>
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Mô tả FB / Link TikTok
												<br><span style="color:#64748B;font-size:11px;">(Nhóm Video thực tế: dán link video TikTok)</span>
											</label>
											<div class="col-md-8 col-sm-8 ">
												<textarea class="form-control" id="" name="txt_cnote" placeholder="Nhập mô tả Facebook hoặc dán link video TikTok (https://www.tiktok.com/@.../video/...)"><?php echo $txt_cnote; ?></textarea>
											</div>
										</div>
										<div class="item form-group">
											<label class="col-form-label col-md-2 col-sm-2 label-align">Image 
												<br><span style="color:red;">(Tin tức: 600x315)</span>
												<br><span style="color:red;">(Dịch vụ: 800x540)</span>
											</label>
											<div class="col-md-8 col-sm-8 ">
												<input name="txt_cthumb_img" type="file" id="txt_cimage" value ="" size="25" style="width:400px;"/>
												 <br>
												 <?php if($txt_cthumb_img != ''): ?>
												 <img style="margin-top:10px" width="200" src="<?php echo $fr_img.'upload/image_article/'.$txt_cthumb_img; ?>"/>
												 <?php endif; ?>
											</div>
										</div>

										<?php $se = !empty($svc_extra) && is_array($svc_extra) ? $svc_extra : []; ?>
										<div id="service-extra-box" style="margin-top:20px;padding:18px;border:1px solid #e2e8f0;border-radius:10px;background:#faf8f7;<?php echo ((int)$nid_cat_news === 2) ? '' : 'display:none;'; ?>">
											<h4 style="margin:0 0 14px;color:#8C0501;font-weight:700;"><i class="fa fa-wrench"></i> Cấu hình Landing Page Chi Tiết Dịch Vụ (tùy biến riêng cho từng dịch vụ)</h4>

											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">3 Cam kết Hero<br><small>(mỗi dòng 1 ý)</small></label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" rows="3" name="svc_extra[hero_checks]" placeholder="Khảo sát miễn phí&#10;Bảo hành 10 năm&#10;Nghiệm thu bằng thử nước"><?php echo htmlspecialchars($se['hero_checks'] ?? ''); ?></textarea>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Tiêu đề hộp báo giá</label>
												<div class="col-md-8 col-sm-8">
													<input type="text" class="form-control" name="svc_extra[price_note_title]" value="<?php echo htmlspecialchars($se['price_note_title'] ?? ''); ?>" placeholder="VD: Báo giá sau khảo sát">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Ghi chú báo giá</label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" rows="2" name="svc_extra[price_note_desc]" placeholder="VD: Kỹ thuật viên đến đo diện tích, kiểm tra nền gạch và báo giá trọn gói trước khi làm."><?php echo htmlspecialchars($se['price_note_desc'] ?? ''); ?></textarea>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Tiêu đề dấu hiệu</label>
												<div class="col-md-8 col-sm-8">
													<input type="text" class="form-control" name="svc_extra[signs_heading]" value="<?php echo htmlspecialchars($se['signs_heading'] ?? ''); ?>" placeholder="VD: Dấu hiệu cần chà lại ron / Phù hợp khi nào?">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">3 Dấu hiệu cần làm<br><small>(Tiêu đề | Mô tả)</small></label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" rows="3" name="svc_extra[signs_items]" placeholder="Ron ố đen, bám bẩn lâu năm | Đường ron xi măng cũ bị xỉn màu, chà không sạch.&#10;Ron nứt vỡ, bong tróc | Khe hở tích tụ bụi bẩn và vi khuẩn.&#10;Thấm nước xuống trần | Nước len qua khe gạch gây ố mốc tầng dưới."><?php echo htmlspecialchars($se['signs_items'] ?? ''); ?></textarea>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Gói dịch vụ bao gồm<br><small>(4 dòng, mỗi dòng 1 ý)</small></label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" rows="4" name="svc_extra[included_items]" placeholder="Khảo sát mặt bằng & thử màu mẫu tận nơi miễn phí&#10;Cắt nạo ron cũ bằng máy hút bụi không ồn&#10;Bơm keo Epoxy chính hãng & miết bóng chuẩn thợ&#10;Vệ sinh bàn giao & bảo hành 10 năm"><?php echo htmlspecialchars($se['included_items'] ?? ''); ?></textarea>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">Quy trình 6 bước riêng<br><small>(Tiêu đề | Mô tả)</small></label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" rows="4" name="svc_extra[process_6]" placeholder="Để trống sẽ tự dùng quy trình 6 bước chuẩn BASE. Nếu nhập: mỗi dòng 1 bước dạng Tiêu đề | Mô tả"><?php echo htmlspecialchars($se['process_6'] ?? ''); ?></textarea>
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">ID Vật tư liên quan<br><small>(VD: 1,2,4)</small></label>
												<div class="col-md-8 col-sm-8">
													<input type="text" class="form-control" name="cproduct_str_id" value="<?php echo htmlspecialchars(!empty($cproduct_str_id) ? $cproduct_str_id : ''); ?>" placeholder="Nhập các ID sản phẩm cách nhau dấu phẩy (để trống tự lấy 3 SP nổi bật)">
												</div>
											</div>
											<div class="item form-group">
												<label class="col-form-label col-md-2 col-sm-2 label-align">FAQ riêng dịch vụ<br><small>(Câu hỏi | Trả lời)</small></label>
												<div class="col-md-8 col-sm-8">
													<textarea class="form-control" rows="4" name="svc_extra[service_faqs]" placeholder="Để trống sẽ tự lấy FAQ chung. Nếu nhập: mỗi dòng 1 câu dạng Câu hỏi | Câu trả lời"><?php echo htmlspecialchars($se['service_faqs'] ?? ''); ?></textarea>
												</div>
											</div>
										</div>
										<script>
										(function(){
											var catSel = document.querySelector('select[name="cbof_nid_cat_news"]');
											var box = document.getElementById('service-extra-box');
											if (catSel && box) {
												var toggleBox = function() { box.style.display = (catSel.value == '2') ? '' : 'none'; };
												catSel.addEventListener('change', toggleBox);
												toggleBox();
											}
										})();
										</script>

										<div class="mt-4">
											<?php
												$is_svc_form = (!empty($nid_cat_news) && (int)$nid_cat_news === 2);
												$news_url_prefix = $is_svc_form ? '/dich-vu/' : '/tin-tuc/';
												$this->load->view('modules/mod_seo_box', array(
													'seo_meta'          => isset($seo_meta) ? $seo_meta : array(),
													'seo_schema_preset' => $is_svc_form ? 'service' : 'article',
													'seo_box_id'        => 'news_' . (int)$nid,
													'seo_box_note'      => 'Áp dụng cho trang chi tiết <code>' . $news_url_prefix . htmlspecialchars((string)$txt_ccode, ENT_QUOTES, 'UTF-8') . '</code> (Dịch vụ / Tin tức).',
												));
											?>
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