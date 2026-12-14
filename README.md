# IT4815E · CrowdSec và Nginx

**20235620 · 20235592** · Mạng thế hệ mới · Đề tài 15

[Đối chiếu TCVN](docs/tcvn-mapping.md) · [So sánh giải pháp](docs/comparison.md) · [Log trích dẫn](proof/observations.txt)

## Phạm vi

Kho này chứa cấu hình phòng vệ cho một máy ảo Ubuntu Server 24.04 mới. Bản công khai dùng trang tĩnh và Basic Auth. Chỉ dùng trong lab riêng. Playbook thay đổi mạng, Nginx, CrowdSec và tắt chuyển tiếp IP.

Bộ ảnh bên dưới thuộc lần chạy **hai VM với PHP ngày 14/12/2026**. Bản công khai không chứa trang cá nhân, dữ liệu thử riêng, chương trình phát sinh lưu lượng hay log thô. Không thể tái tạo đủ năm ca từ kho này. Chưa nghiệm thu bản rút gọn trên VM mới.

## Luồng xử lý

~~~mermaid
flowchart LR
    C[Client] --> N[Nginx]
    N --> L[Access và error log]
    L --> E[CrowdSec Security Engine]
    E --> A[Local API]
    A --> B[Nginx bouncer]
    B --> N
~~~

## Dựng phần phòng vệ

1. Dùng VM mới có sudo, 2 vCPU, RAM 2 GiB và đĩa 20 GiB. Đặt IP host-only 192.168.117.2/24. Giữ mạng 10.77.0.0/24 trống cho bridge nội bộ. Chỉ nối NAT khi cài gói.
2. Từ thư mục gốc chạy lần lượt `bash scripts/bootstrap.sh` và `bash scripts/deploy.sh`. Đặt mật khẩu lab riêng khi được hỏi. Các phiên bản ghim tại [vars.yml](ansible/vars.yml) cần còn trên kho gói.
3. Ngắt NAT. Kiểm tra `sudo nginx -t`, `systemctl is-active nginx crowdsec` và trang http://192.168.117.2:8081/ từ máy chủ. Trang chủ dự kiến trả 200. Khu vực riêng yêu cầu xác thực.
4. Chạy lại deploy trên chính VM đó để kiểm tra khả năng áp dụng lại cấu hình. Giữ thông tin xác thực và log ngoài Git.

## Đọc kết quả 14/12

| Bằng chứng | Quan sát |
|---|---|
| [Ảnh 05](proof/05.jpg) | Cảnh báo 109, quyết định 15098 và HTTP 403 cùng IP |
| [Ảnh 06](proof/06.jpg) | Năm ca hoàn tất. Người dùng hợp lệ vẫn nhận 200 ở trang chủ |
| [Ảnh 08](proof/08.jpg) | Phân tích 62/62 dòng access log và 23/85 dòng error log |

Hai máy khác cả cấu hình ứng dụng. Riêng mã 403 chưa xác định thành phần đã chặn. Các số đếm log không đo tỷ lệ phát hiện. Kết quả chỉ minh họa một phần các điều khoản đã chọn.
