# Lịch sử xử lý: Sửa lỗi responsive hero slider bị cắt nội dung

## Yêu cầu
- Slider hero bị lỗi hiển thị responsive: nội dung bị cắt bên phải trên một số màn hình.
- Các thành phần bên trong (nút CTA) vẫn bị lệch vị trí và không hiển thị đúng.

## Giải pháp & Thay đổi
- `css/style.css`: Thêm CSS reset cho `.basc-container` và `.basc-slide-content` trong hero slider:
  - Reset `max-width: 100%` cho `.basc-slide-content-wrap.basc-container` (vì class `.basc-container` mặc định có `max-width: 1220px` gây cắt trên màn hình nhỏ).
  - Reset `max-width: 100%` cho `.basc-slide-content` (mặc định `max-width: 720px`).
  - Thêm `text-align: left` cho `.basc-slide-content-wrap.basc-container` và `.basc-slide-content`.
  - Điều chỉnh `.basc-slide.has-pure-image .basc-slide-content-wrap`: `bottom: 0`, `padding-bottom: 48px`, `display: flex`, `align-items: flex-end`.
  - Thêm `justify-content: flex-start` cho `.basc-slide-cta-row`.
  - Mobile (768px): cập nhật padding-bottom thành 16px, giữ `display: flex` và `align-items: flex-end`.
  - Thêm `word-wrap: break-word` cho title/desc.
  - Mobile (480px): 2 nút CTA xếp dọc, width 100%.
  - Media query cho tablet/laptop nhỏ (1280px).

## Trạng thái / Lưu ý
- Đã sửa CSS; cần test trên trình duyệt để verify hiển thị đúng.
- Nguyên nhân: `.basc-slide-content-wrap` có class `.basc-container` với `max-width: 1220px` được đặt `position: absolute` → cố định 1220px bất kể viewport.
- Điều chỉnh thêm padding và flex alignment để nút CTA không dính đáy và căn trái đúng.
