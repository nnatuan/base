-- ========================================================
-- FILE SQL: INSERT 3 BÀI VIẾT MẪU VÀO BẢNG base_tnews
-- Danh mục: nid_cat_news = 1 (Tin tức & Kiến thức)
-- Hiển thị trang chủ: chome = '1'
-- Ngày tạo: 2026-11-30
-- ========================================================

-- Xóa trước nếu đã tồn tại để tránh trùng lặp slug
DELETE FROM `base_tnews` WHERE `ccode` IN (
    'kinh-nghiem-chon-mau-keo-ron-epoxy-hop-gach',
    'so-sanh-keo-ron-epoxy-voi-xi-mang-trang',
    'quy-trinh-6-buoc-tu-cha-ron-epoxy-tai-nha'
);

-- Chèn 3 bài viết mẫu
INSERT INTO `base_tnews` (
    `nid_section_news`,
    `nid_cat_news`,
    `ccode`,
    `ctitle`,
    `cview`,
    `cauthor`,
    `ctag`,
    `nhit`,
    `cshort_content`,
    `ccontent`,
    `cimage_thumb`,
    `nactive`,
    `nstatus`,
    `chome`,
    `cnote`,
    `cindex`,
    `niduser01`,
    `ctime`,
    `ddate01`,
    `cmphq`
) VALUES
(
    6,
    1,
    'kinh-nghiem-chon-mau-keo-ron-epoxy-hop-gach',
    'Kinh Nghiệm Chọn Bảng Màu Keo Ron Epoxy Phù Hợp Từng Loại Gạch',
    'fa-n',
    'Chuyên gia Ron Gạch BASE',
    'keo chà ron, keo epoxy, kinh nghiệm chà ron, chọn màu ron, bảng màu keo ron',
    128,
    'Bí quyết phối màu ron đồng điệu hoặc tương phản tinh tế giúp không gian phòng khách, phòng tắm trở nên sang trọng và rộng rãi hơn.',
    '<h2>Bí Quyết Lựa Chọn Bảng Màu Keo Ron Epoxy Hoàn Hảo Cho Không Gian</h2>
<p>Đường ron gạch không chỉ đóng vai trò liên kết và chống thấm mà còn là yếu tố thẩm mỹ mang tính quyết định đến vẻ đẹp tổng thể của sàn và vách ốp. Với bảng màu đa dạng hơn 24 sắc thái từ keo chà ron Epoxy BASE, việc chọn đúng gam màu sẽ nâng tầm giá trị ngôi nhà của bạn.</p>

<h3>1. Nguyên Tắc Phối Màu Đồng Điệu (Tone-sur-Tone)</h3>
<p>Đây là giải pháp an toàn và được ưa chuộng nhất trong các phong cách thiết kế hiện đại:</p>
<ul>
    <li><strong>Gạch trắng bóng hoặc mờ:</strong> Sử dụng keo ron trắng sứ (Pure White) hoặc trắng ngọc trai để tạo bề mặt liền mạch, giúp không gian có cảm giác rộng rãi hơn.</li>
    <li><strong>Gạch vân đá Marble, Granite xám nhẹ:</strong> Kết hợp cùng keo ron màu xám khói (Light Grey) hoặc xám xi măng, làm mờ đi các ranh giới cắt xẻ của gạch.</li>
    <li><strong>Gạch giả gỗ:</strong> Lựa chọn keo màu nâu gỗ (Wood Brown) hoặc vàng sồi để mạch ron hòa quyện tự nhiên như sàn gỗ thật.</li>
</ul>

<h3>2. Phong Cách Tương Phản Tinh Tế (Contrasting Style)</h3>
<p>Nếu bạn yêu thích phong cách tối giản, cá tính hoặc Indochine cổ điển, màu ron tương phản sẽ là điểm nhấn ấn tượng:</p>
<ul>
    <li><strong>Gạch thẻ trắng ốp bếp/nhà tắm:</strong> Đi cùng đường ron xám đậm hoặc đen tuyền giúp các khối gạch nổi bật, hiện đại và sạch sẽ.</li>
    <li><strong>Gạch bông hoặc gạch Mosaic:</strong> Chọn màu ron nhấn vào tông màu chủ đạo của họa tiết để tạo chiều sâu thị giác.</li>
</ul>

<h3>3. Dòng Keo Ron Ánh Kim Tuyến Cho Không Gian Sang Trọng</h3>
<p>Đối với sảnh đón, phòng khách biệt thự, khách sạn hoặc các mảng tường trang trí, keo ron Epoxy ánh vàng kim (Gold Glitter) hoặc ánh bạc (Silver Shimmer) sẽ tạo hiệu ứng lấp lánh sang trọng dưới ánh đèn trần thạch cao.</p>

<blockquote><p><strong>Lời khuyên từ chuyên gia BASE:</strong> Luôn thử trước một đoạn keo mẫu nhỏ trên mẫu gạch thực tế dưới ánh sáng tự nhiên và ánh đèn phòng để đưa ra quyết định chính xác nhất trước khi thi công diện rộng.</p></blockquote>',
    '',
    1,
    1,
    '1',
    'Kinh nghiệm chọn màu keo ron Epoxy phù hợp cho gạch lát nền và ốp tường chuẩn kiến trúc sư.',
    '1',
    1,
    '0',
    '2026-11-25',
    '0'
),
(
    6,
    1,
    'so-sanh-keo-ron-epoxy-voi-xi-mang-trang',
    'So Sánh Chi Tiết: Keo Chà Ron Epoxy 2 Thành Phần và Xi Măng Trắng',
    'fa-n',
    'Chuyên gia Ron Gạch BASE',
    'so sánh keo chà ron, xi măng trắng, keo epoxy 2 thành phần, chống thấm ron',
    254,
    'Vì sao keo Epoxy 2 thành phần đang dần thay thế hoàn toàn xi măng trắng truyền thống nhờ độ bền 10 năm, chống ố vàng và kháng nước 100%?',
    '<h2>Cuộc Cách Mạng Thay Thế Xi Măng Trắng Bằng Keo Chà Ron Epoxy</h2>
<p>Trong nhiều thập kỷ, bột chà ron gốc xi măng trắng là vật liệu phổ biến nhất trong xây dựng. Tuy nhiên, sau một thời gian ngắn sử dụng, đường ron xi măng bộc lộ hàng loạt nhược điểm như ố vàng, bám rêu mốc, nứt nẻ và thấm dột. Keo ron Epoxy 2 thành phần ra đời như giải pháp thay thế hoàn hảo.</p>

<h3>Bảng So Sánh Chi Tiết Các Tiêu Chí Kỹ Thuật</h3>
<table class="table table-bordered" style="width: 100%; border-collapse: collapse; margin: 20px 0;">
    <thead>
        <tr style="background-color: #f8f9fa;">
            <th style="padding: 10px; border: 1px solid #dee2e6;">Tiêu chí</th>
            <th style="padding: 10px; border: 1px solid #dee2e6;">Xi măng trắng truyền thống</th>
            <th style="padding: 10px; border: 1px solid #dee2e6; color: #a11414;">Keo ron Epoxy 2 thành phần BASE</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><strong>Khả năng chống thấm</strong></td>
            <td style="padding: 10px; border: 1px solid #dee2e6;">Hút nước, dễ thấm dột xuống sàn dưới sau 6-12 tháng</td>
            <td style="padding: 10px; border: 1px solid #dee2e6; font-weight: bold; color: #28a745;">Kháng nước tuyệt đối 100%, bảo vệ sàn vĩnh viễn</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><strong>Chống nấm mốc & ố đen</strong></td>
            <td style="padding: 10px; border: 1px solid #dee2e6;">Bề mặt xốp rỗng, dễ bám bẩn, khó tẩy rửa, tích tụ vi khuẩn</td>
            <td style="padding: 10px; border: 1px solid #dee2e6; font-weight: bold; color: #28a745;">Bóng mịn như men sứ, lau sạch dầu mỡ chỉ bằng khăn ẩm</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><strong>Độ bền & liên kết</strong></td>
            <td style="padding: 10px; border: 1px solid #dee2e6;">Co ngót, giòn, dễ nứt vỡ khi gạch giãn nở nhiệt</td>
            <td style="padding: 10px; border: 1px solid #dee2e6; font-weight: bold; color: #28a745;">Độ dẻo dai cao, bám dính cực chắc, không nứt nẻ</td>
        </tr>
        <tr>
            <td style="padding: 10px; border: 1px solid #dee2e6;"><strong>Tuổi thọ trung bình</strong></td>
            <td style="padding: 10px; border: 1px solid #dee2e6;">1 – 2 năm phải làm lại hoặc tẩy rửa hóa chất độc hại</td>
            <td style="padding: 10px; border: 1px solid #dee2e6; font-weight: bold; color: #28a745;">Trên 10 năm không đổi màu, không bong tróc</td>
        </tr>
    </tbody>
</table>

<h3>Kết Luận & Hiệu Quả Kinh Tế</h3>
<p>Mặc dù chi phí đầu tư ban đầu của keo Epoxy cao hơn xi măng trắng, nhưng xét về lâu dài, keo Epoxy giúp gia chủ tiết kiệm hàng chục triệu đồng chi phí đục phá, chống thấm lại sàn và công sức cọ rửa nhà tắm hàng tuần.</p>',
    '',
    1,
    1,
    '1',
    'So sánh toàn diện ưu nhược điểm giữa keo chà ron Epoxy và xi măng trắng truyền thống.',
    '2',
    1,
    '0',
    '2026-11-20',
    '0'
),
(
    6,
    1,
    'quy-trinh-6-buoc-tu-cha-ron-epoxy-tai-nha',
    'Hướng Dẫn 6 Bước Tự Thi Công Bắn Keo Ron Gạch Tại Nhà Chuẩn Thợ',
    'fa-n',
    'Chuyên gia Ron Gạch BASE',
    'hướng dẫn tự chà ron, quy trình bắn keo ron, bi cầu miết ron, tự làm tại nhà',
    342,
    'Chi tiết quy trình cạo nạo rãnh ron cũ, lắp súng trợ lực đôi, bơm keo đều tay và dùng bi cầu miết đường ron bóng mịn như men sứ.',
    '<h2>Quy Trình 6 Bước Tự Thi Công Keo Ron Epoxy Tại Nhà Chuẩn Đẹp</h2>
<p>Với bộ dụng cụ thi công chuyên dụng từ BASE gồm súng bắn keo trợ lực đôi, vòi trộn xoắn ốc, bi cầu miết ron và dao sủi keo thừa, bất kỳ ai cũng có thể tự hoàn thiện đường ron nhà mình đẹp phẳng mịn chuẩn thợ.</p>

<h3>Bước 1: Chuẩn Bị Dụng Cụ & Mặt Bằng</h3>
<ul>
    <li>Chai keo Epoxy BASE 2 thành phần (400ml).</li>
    <li>Súng bắn keo trợ lực đôi + Vòi trộn keo xoắn ốc.</li>
    <li>Bộ bi cầu miết mạch inox nhiều kích cỡ (phi 5, 7, 9, 11mm).</li>
    <li>Dao sủi ron thừa hoặc bay sủi sắc bén.</li>
    <li>Vít cạo ron cũ hoặc máy cắt ron mini + máy hút bụi.</li>
</ul>

<h3>Bước 2: Cạo Nạo & Vệ Sinh Mạch Ron</h3>
<p>Dùng vít móc hoặc máy nạo ron lấy sạch lớp xi măng cũ sâu tối thiểu 2–3mm. Dùng máy hút bụi hoặc cọ quét thật sạch bụi bẩn và lau khô mép gạch. <em>Lưu ý: Mạch gạch phải khô ráo hoàn toàn trước khi bơm keo.</em></p>

<h3>Bước 3: Lắp Keo Vào Súng & Xả Đoạn Đầu</h3>
<p>Cắt đầu vòi keo theo góc 45 độ vừa với độ rộng khe gạch. Lắp vòi xoắn vào chai keo, siết chặt nắp và đặt vào súng. Bóp bỏ khoảng 20–30cm đoạn keo đầu tiên ra bìa giấy để đảm bảo hai thành phần A và B đã được trộn hòa quyện 100%.</p>

<h3>Bước 4: Bơm Keo Đều Tay Vào Mạch Gạch</h3>
<p>Cầm súng nghiêng một góc 45–60 độ, bóp cò đều tay và di chuyển dọc theo khe ron với tốc độ ổn định sao cho lượng keo bơm lồi nhẹ qua mặt gạch.</p>

<h3>Bước 5: Dùng Bi Cầu Miết Đường Ron</h3>
<p>Trong vòng 5–10 phút sau khi bơm keo, chọn viên bi cầu vừa kích thước mạch ron, đặt nghiêng và kéo miết đều tay theo chiều đường ron. Thao tác này giúp nén chặt keo vào khe và tạo bề mặt cong bóng mịn như men sứ, đồng thời đẩy phần keo thừa sang hai bên mép gạch.</p>

<h3>Bước 6: Chờ Khô & Sủi Bóc Keo Thừa</h3>
<p>Để keo khô tự nhiên từ 2,5 – 4 giờ (khi keo đã đóng rắn se cứng). Dùng dao sủi đẩy nhẹ hai bên mép gạch, dải keo thừa sẽ tự động tách rời từng mảng dễ dàng, để lại đường ron phẳng mịn, sáng bóng hoàn hảo.</p>',
    '',
    1,
    1,
    '1',
    'Hướng dẫn tự thi công bắn keo chà ron Epoxy tại nhà chi tiết 6 bước chuẩn thợ chuyên nghiệp.',
    '3',
    1,
    '0',
    '2026-11-15',
    '0'
);
