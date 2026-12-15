# Bằng chứng thực nghiệm

Đây là bản đã lọc để chia sẻ. Bản gốc lưu riêng.

## Lượt chạy ngày 14/12/2026

- [Kiểm tra cách ly](tcvn-20261214/setup-isolation-summary.txt)
- [Máy đối chứng](tcvn-20261214/raw-summary.txt) và [máy CrowdSec](tcvn-20261214/crowdsec-run-summary.txt)
- [Cảnh báo 109 và quyết định 15098](tcvn-20261214/crowdsec-proof-summary.txt) · [Log truy cập](tcvn-20261214/source-crowdsec-lab-access.log)
- [Chỉ số giám sát](tcvn-20261214/crowdsec-monitoring-summary.txt) · [Ảnh 05–08](tcvn-20261214/screenshots/) · [Đối chiếu TCVN](../docs/tcvn-mapping.md)
- [Lượt trước không đạt](tcvn-20261214/previous-failed-attempt/README.md)

## Cách đọc dữ liệu

Các thư mục khác chứa kết quả lịch sử và bản sao kiểm tra. Có cả lượt không đạt hoặc dở dang. Một lượt có thể xuất hiện nhiều lần. Không cộng gộp các bản sao thành số lần thử độc lập.

Log truy cập giữ thời gian, IP nội bộ, tài nguyên công khai, trạng thái và số byte. Đường dẫn khác được thay bằng [other]. Log lỗi được tổng hợp theo mức độ. Các tệp quyết định trước và sau có thể chỉ chứa số lượng theo IP. JSON, CSV, TSV và chỉ số đã được lọc trường hoặc dòng.

Không đưa lên thông tin đăng nhập, lệnh thử nghiệm, đường dẫn cá nhân, tệp thực thi, bản sao cấu hình máy hay toàn bộ log gốc. Các tệp đã lọc không thay thế bản gốc khi cần kiểm tra tính toàn vẹn.
