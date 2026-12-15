# IT4815E · CrowdSec và Nginx

**20235620 · 20235592** · Mạng thế hệ mới · Đề tài 15

[Đối chiếu TCVN](docs/tcvn-mapping.md) · [So sánh giải pháp](docs/comparison.md) · [Kho bằng chứng](evidence/README.md) · [Log trích dẫn](proof/observations.txt)

## Phạm vi

Trang chủ dùng [PHP 8.3](web/index.php), PHP-FPM và Nginx. [Tài nguyên ngoại tuyến](web/assets/soict/sources.json) lấy từ [trang hồ sơ SoICT](https://soict.hust.edu.vn/en/ph-d-tran-hoang-hai.html) cho bài tập. Không cần tải lại tài nguyên khi chạy. Không có backend WordPress hay cơ sở dữ liệu của trường.

Bạn tự chọn nền tảng ảo hóa và tạo một VM Ubuntu Server 24.04. [Playbook Ansible](ansible/site.yml) chạy bên trong VM để cấu hình CrowdSec, Nginx, PHP-FPM và Basic Auth. Bạn có thể tự chọn kịch bản đánh giá phù hợp với lab của mình.

Nhóm dùng thêm máy đối chứng trong buổi demo. [Năm kịch bản](#nam-kich-ban) dưới đây là tài liệu tham khảo. Kho mã không kèm ảnh đĩa VM, các endpoint thử nghiệm riêng hay công cụ tạo lưu lượng.

Chỉ dùng VM lab riêng. Playbook thay đổi mạng, Nginx, CrowdSec và tắt chuyển tiếp IP.

## Luồng xử lý

~~~mermaid
flowchart LR
    C[Client] --> N[Nginx]
    N --> P[PHP-FPM 8.3] --> W[index.php]
    N --> L[Access và error log]
    L --> E[CrowdSec Security Engine]
    E --> A[Local API]
    A --> B[Nginx bouncer]
    B --> N
~~~

## Dựng phần phòng vệ

Cấu hình gợi ý cho VM có sudo gồm 2 vCPU, RAM 2 GiB và đĩa 20 GiB. Đặt IP host-only 192.168.117.2/24. Giữ mạng 10.77.0.0/24 trống cho bridge nội bộ. Dùng NAT tạm thời để tải mã và cài gói.

Trên Ubuntu Server 24.04, cài Git rồi tải mã nguồn.

~~~bash
sudo apt-get update
sudo apt-get install -y git
git clone https://github.com/vitural2904/-IT4815E_crowdsec_20235620_20235592.git crowdsec-lab
cd crowdsec-lab
~~~

1. Từ thư mục gốc chạy lần lượt `bash scripts/bootstrap.sh` và `bash scripts/deploy.sh`. Đặt mật khẩu lab riêng khi được hỏi. Các phiên bản ghim tại [vars.yml](ansible/vars.yml) cần còn trên kho gói.
2. Ngắt NAT. Kiểm tra `sudo nginx -t`, `systemctl is-active nginx crowdsec php8.3-fpm` và trang http://192.168.117.2:8081/ từ máy chủ. Cả / và /index.php phải hiển thị cùng hồ sơ, có ảnh và CSS, HTTP 200. Khu vực riêng yêu cầu xác thực.
3. Chạy lại deploy trên chính VM đó để kiểm tra khả năng áp dụng lại cấu hình. Giữ thông tin xác thực và log ngoài Git.

<a id="nam-kich-ban"></a>
## Năm kịch bản tham khảo

Kết quả dưới đây thuộc lab hai máy ngày 14/12/2026. Xem [tổng hợp lượt chạy](proof/06.jpg) và [nhật ký trích dẫn](proof/observations.txt).

| Kịch bản | ID cảnh báo | Quan sát trên máy có CrowdSec |
|---|---|---|
| Dò mật khẩu | 105, 106 | Trang công khai trả 403 cho nguồn bị chặn |
| Dò đường dẫn | 107, 110 | Các yêu cầu sau khi chặn nhận 403 |
| Dò tệp nhạy cảm | 108 | Cả đường dẫn có và không có tệp đều trả 403 sau khi chặn |
| Truy cập vượt thư mục | 109 | Quyết định 15098 và log 403 ghi cùng IP |
| SQL injection | 111 | Ứng dụng không trả bản ghi mô phỏng. CrowdSec ghi nhận cảnh báo và chặn IP |

## Bằng chứng

| Bằng chứng | Quan sát |
|---|---|
| [Ảnh 05](proof/05.jpg) | Cảnh báo 109, quyết định 15098 và HTTP 403 cùng IP |
| [Ảnh 06](proof/06.jpg) | Năm ca hoàn tất. Người dùng hợp lệ vẫn nhận 200 ở trang chủ |
| [Ảnh 08](proof/08.jpg) | Phân tích 62/62 dòng access log và 23/85 dòng error log |

Hai máy khác cả cấu hình ứng dụng. Riêng mã 403 chưa xác định thành phần đã chặn. Các số đếm log không đo tỷ lệ phát hiện. Kết quả chỉ minh họa một phần các điều khoản đã chọn.

## Kiểm tra trang sau triển khai

Từ thư mục repo trên VM, chạy `python3 scripts/check-homepage.py`. Công cụ đối chiếu nội dung trang chủ, /index.php và 16 tài nguyên với bản trong Git. Ảnh nền banner-link.jpg không có trong bản gốc ngoại tuyến nên mục tương ứng trong sources.json để trống. Kiểm tra này chỉ bao phủ web.

Đã kiểm tra trang chủ từ bản clone bằng PHP 8.3. Chưa kiểm chứng toàn bộ playbook trên VM mới.
