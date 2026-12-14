# So sánh giải pháp

So sánh theo cùng bài toán: nhận ra request lỗi trong log và chặn nguồn. Không có số đo hiệu năng trong tài liệu này.

| Tiêu chí | ACL IP tĩnh | Fail2ban | CrowdSec trong lab |
|---|---|---|---|
| Nhận diện nguồn cần chặn | Người quản trị nhập IP | Filter đọc log và đếm lỗi | Parser chuẩn hóa log; scenario đánh giá mẫu |
| Nơi thực thi | Firewall hoặc ACL | Action do jail cấu hình | Lua bouncer trong Nginx |
| Phát hiện tự động | Không | Có, nếu có filter phù hợp | Có, nếu có parser và scenario phù hợp |
| Cần dịch vụ khác | Firewall | Action có thể cần firewall | Nginx bouncer và LAPI |
| Chi phí vận hành | Thấp; cập nhật IP thủ công | Quản lý filter, jail và action | Quản lý parser, scenario, profile và bouncer |
| Điểm yếu | Không theo kịp IP thay đổi nếu không cập nhật | Phụ thuộc log, filter, action | Phụ thuộc log, địa chỉ nguồn và thời gian đồng bộ |
| Dữ liệu cộng đồng | Không có sẵn | Không phải phần lõi đang so sánh | Có tích hợp CAPI; lab này tắt |

Fail2ban cũng áp dụng cho nhiều loại dịch vụ nếu có filter và action phù hợp. Không kết luận công cụ nào nhanh hoặc chính xác hơn nếu chưa đo trên cùng máy, cùng log, cùng số request và cùng chính sách.

Nginx limit_req là giới hạn tốc độ theo khóa, thường là IP. Nó không phải phát hiện hành vi bằng log. Có thể dùng cùng CrowdSec trong một bài thử riêng, nhưng không cần để hoàn thành bản lõi.

Nguồn: [Fail2ban upstream](https://github.com/fail2ban/fail2ban), [Nginx limit_req](https://nginx.org/en/docs/http/ngx_http_limit_req_module.html).
