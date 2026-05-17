document.addEventListener("DOMContentLoaded", function () {
    //  1. Slider ảnh tự động
    const images = [
        "./asset/img/img1.png",
        "./asset/img/img2.png"
    ];
    let currentIndex = 0;
    const slideImg = document.getElementById("slide");
    if (slideImg) {
        setInterval(() => {
            currentIndex = (currentIndex + 1) % images.length;//phép chia lấy dư nếucurrentIndex là 0 thì (0+1)%2=1, nếucurrentIndex là 1 thì (1+1)%2=0
            slideImg.src = images[currentIndex]; //thay đổi src của id:slide
        }, 2500);
    }
    //  2. Click “Đặt lịch ngay”
    document.querySelectorAll(".box-doctor .booking-now").forEach(button => {
        button.addEventListener("click", function () {
            const box = this.closest(".box-doctor");

            //  Lấy dữ liệu từ data-* attributes
            const tenBS = box.dataset.bacsi;
            const maCK = box.dataset.mack;

            //  Gán tên bác sĩ vào form
            const bacsiSelect = document.getElementById("bacsi");
            bacsiSelect.innerHTML = "<option selected>" + tenBS + "</option>";

            //  Gán chuyên khoa vào form
            const chuyenkhoaSelect = document.getElementById("chuyenkhoa");
            chuyenkhoaSelect.value = maCK;

            //  Gọi AJAX để load dịch vụ theo chuyên khoa
            fetch("/Vien_A/admin/ajax/ajax_load.php", {
                method: "POST",
                headers: {
                    "Content-Type": "application/x-www-form-urlencoded"
                },
                body: "machuyenkhoa=" + encodeURIComponent(maCK)
            })
                .then(response => {
                    if (!response.ok) throw new Error("Lỗi kết nối đến máy chủ");
                    return response.json();
                })
                .then(data => {
                    const dichvuSelect = document.getElementById("dichvu");
                    dichvuSelect.innerHTML = "<option value=''></option>";
                    data.dichvu.forEach(dv => {
                        const option = document.createElement("option");
                        option.value = dv.tendichvu || ""; // nếu có id
                        option.text = dv.tendichvu;
                        dichvuSelect.add(option);
                    });
                })
                .catch(error => {
                    console.error("Lỗi khi tải dịch vụ:", error);
                    alert("Không thể tải danh sách dịch vụ. Vui lòng thử lại sau.");
                });

            //  Cuộn xuống form đặt lịch
            document.getElementById("form-dk").scrollIntoView({
                behavior: "smooth"
            });
        });
    });

    //  3. Thay đổi chuyên khoa → load bác sĩ & dịch vụ
    const chuyenkhoaSelect = document.getElementById("chuyenkhoa");
    chuyenkhoaSelect?.addEventListener("change", function () {
        const machuyenkhoa = this.value;

        fetch("/Vien_A/admin/ajax/ajax_load.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "machuyenkhoa=" + encodeURIComponent(machuyenkhoa)
        })
            .then(response => {
                if (!response.ok) throw new Error("Lỗi kết nối");
                return response.json();
            })
            .then(data => {
                const bacsiSelect = document.getElementById("bacsi");
                const dichvuSelect = document.getElementById("dichvu");

                bacsiSelect.innerHTML = "<option value=''></option>";
                dichvuSelect.innerHTML = "<option value=''></option>";

                data.bacsi.forEach(bs => {
                    const option = document.createElement("option");
                    option.text = bs.tenbacsi;
                    bacsiSelect.add(option);
                });

                data.dichvu.forEach(dv => {
                    const option = document.createElement("option");
                    option.value = dv.tendichvu;
                    option.text = dv.tendichvu;
                    dichvuSelect.add(option);
                });
            })
            .catch(error => {
                console.error("Lỗi khi tải dữ liệu:", error);
                alert("Không thể tải dữ liệu. Vui lòng thử lại.");
            });
    });

    const btnSelectCK = document.getElementById("button-select-ck");
    const popupCK = document.getElementById("popup-ck");
    const closeBtn = document.querySelector(".close-btn");

    btnSelectCK?.addEventListener("click", () => {
        popupCK?.classList.remove("hidden");
    });

    // 5. Đóng popup khi click dấu X
    closeBtn?.addEventListener("click", () => {
        popupCK?.classList.add("hidden");
    });

    // 6. Tìm kiếm chuyên khoa theo tên
    const searchInput = document.getElementById("search-ck");
    searchInput?.addEventListener("input", function () {
        const keyword = this.value.toLowerCase();
        const items = document.querySelectorAll(".khoa_item");

        items.forEach(item => {
            const name = item.getAttribute("data-name")?.toLowerCase() || "";
            item.style.display = name.includes(keyword) ? "block" : "none";
        });
    });
    // 7. Click vào chuyên khoa → load bác sĩ theo mã chuyên khoa //tìm bác sĩ theo chuyên khoa
    document.querySelectorAll(".khoa_item").forEach(item => {
        item.addEventListener("click", function () {
            const machuyenkhoa = this.dataset.mack;
            console.log("Mã chuyên khoa gửi đi:", machuyenkhoa);

            fetch("/Vien_A/admin/ajax/ajax_load_bs.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "machuyenkhoa=" + encodeURIComponent(machuyenkhoa)
            })
                .then(response => {
                    if (!response.ok) throw new Error("Lỗi kết nối");
                    return response.json();
                })
                .then(data => {
                    const doctorList = document.getElementById("doctor-list");
                    doctorList.innerHTML = ""; // Xóa danh sách cũ

                    if (!data.bacsi || data.bacsi.length === 0) {
                        doctorList.innerHTML = "<p>Không tìm thấy bác sĩ cho chuyên khoa này.</p>";
                        return;
                    }

                    data.bacsi.forEach(bs => {
                        const div = document.createElement("div");
                        div.className = "box-doctor";
                        const imgHTML = bs.avartar
                            ? `<img src="data:image/jpeg;base64,${bs.avartar}" alt="Ảnh bác sĩ">`
                            : `<img src="default-icon.png" alt="Ảnh mặc định">`;
                        div.innerHTML = `
                        <div class="img-doc">${imgHTML}</div>
                        <div class="name-doc">${bs.tenbacsi}</div>
                        <div class="chucvi-doc">${bs.chucvi}</div>
                        <div class="booking-now">
                            <h4><a href="#">Đặt lịch ngay</a></h4>
                            <div class="ti-arrow-right"></div>
                        </div>
                    `;
                        doctorList.appendChild(div);
                        popupCK?.classList.add("hidden");
                    });
                })
                .catch(error => {
                    const errorMessage = `Lỗi khi tải bác sĩ: ${error.message || error}`;
                    console.error(errorMessage);

                    // Hiển thị lỗi ra giao diện
                    const errorBox = document.getElementById("error-message");
                    if (errorBox) {
                        errorBox.textContent = errorMessage;
                        errorBox.classList.remove("hidden");
                    } else {
                        alert(errorMessage); // fallback nếu không có vùng hiển thị
                    }
                });

        });
    });

    // 8. Auto-select Chuyen Khoa, Bac si, Dich Vu & Thoi gian from URL parameters
    const urlParams = new URLSearchParams(window.location.search);
    const bookingCK = urlParams.get('booking_ck');
    const bookingBS = urlParams.get('booking_bs');
    const bookingDV = urlParams.get('booking_dv');
    const bookingDate = urlParams.get('booking_date');
    const bookingTime = urlParams.get('booking_time');

    if (bookingCK) {
        const ckSelect = document.getElementById("chuyenkhoa");
        if (ckSelect) {
            ckSelect.value = bookingCK;
            
            // Tự động điền ngày giờ nếu có
            if (bookingDate) {
                const dateInput = document.querySelector('input[name="ngaykham"]');
                if (dateInput) dateInput.value = bookingDate;
            }
            if (bookingTime) {
                const timeSelect = document.querySelector('select[name="khunggio"]');
                if (timeSelect) timeSelect.value = bookingTime;
            }

            // Gọi fetch để load Bác sĩ và Dịch vụ tương ứng
            fetch("/Vien_A/admin/ajax/ajax_load.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "machuyenkhoa=" + encodeURIComponent(bookingCK)
            })
                .then(response => response.json())
                .then(data => {
                    const bacsiSelect = document.getElementById("bacsi");
                    const dichvuSelect = document.getElementById("dichvu");

                    bacsiSelect.innerHTML = "<option value=''>Chọn bác sĩ</option>";
                    dichvuSelect.innerHTML = "<option value=''>Chọn dịch vụ</option>";

                    data.bacsi.forEach(bs => {
                        const option = document.createElement("option");
                        option.value = bs.tenbacsi; // Gán value bằng tên bác sĩ để dễ select
                        option.text = bs.tenbacsi;
                        bacsiSelect.add(option);
                    });

                    // Auto-select bác sĩ nếu có trên URL
                    if (bookingBS) {
                        bacsiSelect.value = bookingBS;
                    }

                    data.dichvu.forEach(dv => {
                        const option = document.createElement("option");
                        option.value = dv.tendichvu;
                        option.text = dv.tendichvu;
                        dichvuSelect.add(option);
                    });

                    // Auto-select dịch vụ nếu có trên URL
                    if (bookingDV) {
                        dichvuSelect.value = bookingDV;
                    }

                    // Tự động cuộn tới form booking nếu có request
                    document.getElementById("booking").scrollIntoView({ behavior: "smooth" });
                    // Tự động tải khung giờ nếu có ngày giờ từ URL
                    if (bookingDate || bookingTime) {
                        loadKhungGio(bookingDate, bookingTime);
                    }
                })
                .catch(error => console.error("Lỗi khi tải dữ liệu auto-select:", error));
        }
    }

    // --- 9. Logic load khung giờ động trên Form Đặt Lịch ---
    const dateInput = document.getElementById('ngaykham');
    const khungGioSelect = document.getElementById('khunggio');
    const defaultSlots = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'];

    function loadKhungGio(autoSelectDate = null, autoSelectTime = null) {
        let selectedDate = autoSelectDate || (dateInput ? dateInput.value : '');
        const selectedBacsi = document.getElementById('bacsi') ? document.getElementById('bacsi').value : null;

        if (!khungGioSelect) return;

        if (!selectedBacsi) {
            khungGioSelect.innerHTML = '<option value="">-- Vui lòng chọn bác sĩ trước --</option>';
            return;
        }

        khungGioSelect.innerHTML = '<option value="">-- Đang tải lịch... --</option>';

        fetch("/Vien_A/admin/ajax/ajax_check_slots.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: `ngaykham=${selectedDate}&bacsi=${encodeURIComponent(selectedBacsi)}`
        })
        .then(res => res.json())
        .then(data => {
            // Cập nhật lại ngày nếu server tự động tìm ngày
            if (data.auto_date && dateInput) {
                dateInput.value = data.auto_date;
                selectedDate = data.auto_date;
            }

            khungGioSelect.innerHTML = '<option value="">-- Chọn khung giờ --</option>';
            let hasAvailableSlot = false;
            
            const bookedSlots = data.booked || [];
            const casang = data.casang || [];
            const cachieu = data.cachieu || [];
            const allSlots = casang.concat(cachieu);

            if (allSlots.length === 0) {
                khungGioSelect.innerHTML = '<option value="">-- Bác sĩ chưa có lịch --</option>';
                return;
            }

            // Group ca sáng
            if (casang.length > 0) {
                const optGroupSang = document.createElement("optgroup");
                optGroupSang.label = "Buổi sáng";
                casang.forEach(slot => {
                    const isBooked = bookedSlots.includes(slot);
                    const option = document.createElement("option");
                    option.value = slot;
                    
                    if (isBooked) {
                        option.text = `${slot} (Đã kín lịch)`;
                        option.disabled = true;
                    } else {
                        option.text = slot;
                        hasAvailableSlot = true;
                    }
                    optGroupSang.appendChild(option);
                });
                khungGioSelect.appendChild(optGroupSang);
            }

            // Group ca chiều
            if (cachieu.length > 0) {
                const optGroupChieu = document.createElement("optgroup");
                optGroupChieu.label = "Buổi chiều";
                cachieu.forEach(slot => {
                    const isBooked = bookedSlots.includes(slot);
                    const option = document.createElement("option");
                    option.value = slot;
                    
                    if (isBooked) {
                        option.text = `${slot} (Đã kín lịch)`;
                        option.disabled = true;
                    } else {
                        option.text = slot;
                        hasAvailableSlot = true;
                    }
                    optGroupChieu.appendChild(option);
                });
                khungGioSelect.appendChild(optGroupChieu);
            }

            if (!hasAvailableSlot) {
                khungGioSelect.innerHTML = '<option value="">-- Đã kín lịch ngày này --</option>';
            }

            // Nếu có auto-select time từ URL thì gán
            if (autoSelectTime) {
                khungGioSelect.value = autoSelectTime;
            }
        })
        .catch(err => {
            console.error("Lỗi tải khung giờ", err);
            khungGioSelect.innerHTML = '<option value="">-- Lỗi tải lịch --</option>';
        });
    }

    // Lắng nghe sự kiện đổi ngày và đổi bác sĩ để load lại khung giờ
    if (dateInput) {
        dateInput.addEventListener('change', () => loadKhungGio());
    }
    const bsSelectObj = document.getElementById('bacsi');
    if (bsSelectObj) {
        bsSelectObj.addEventListener('change', () => loadKhungGio());
    }
});