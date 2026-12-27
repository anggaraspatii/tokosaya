document.addEventListener("DOMContentLoaded", function () {
    const kalenderEl = document.getElementById("kalender");

    if (!kalenderEl) {
        return;
    }

    const kalender = new FullCalendar.Calendar(kalenderEl, {
        locale: "id",
        initialView: "dayGridMonth",
        height: "auto",

        headerToolbar: {
            left: "prev,next today",
            center: "title",
            right: "dayGridMonth,timeGridWeek,listMonth",
        },

        buttonText: {
            today: "Hari ini",
            month: "Bulan",
            week: "Minggu",
            list: "Agenda",
        },
        events: {
            url: kalenderEl.dataset.urlData,
            method: "GET",
            failure: function () {
                alert("Gagal mengambil data kalender.");
            },
        },

        eventSourceSuccess: function (content) {
            const checkbox = document.getElementById("tampilkanPesananDikirim");

            if (!checkbox || checkbox.checked) {
                return content;
            }

            return content.filter(
                (event) => event.extendedProps?.sumber !== "pesanan_dikirim",
            );
        },

        eventDataTransform: function (eventData) {
            if (eventData.extendedProps?.sumber === "pesanan_dikirim") {
                eventData.backgroundColor = "#E9ECEF";
                eventData.borderColor = "#CED4DA";
                eventData.textColor = "#495057";
            }

            return eventData;
        },

        eventDidMount: function (info) {
            const jenis = info.event.extendedProps.jenis;

            const warnaAgenda = {
                promosi: "#2E7D32",
                pengiriman: "#1565C0",
                lainnya: "#6C757D",
            };

            if (warnaAgenda[jenis]) {
                info.el.style.setProperty(
                    "background-color",
                    warnaAgenda[jenis],
                    "important",
                );
                info.el.style.setProperty(
                    "border-color",
                    warnaAgenda[jenis],
                    "important",
                );
            }

            if (info.event.extendedProps.sumber === "pesanan_dikirim") {
                info.el.style.setProperty(
                    "background-color",
                    "#E9ECEF",
                    "important",
                );
                info.el.style.setProperty(
                    "border-color",
                    "#CED4DA",
                    "important",
                );
                info.el.style.setProperty("color", "#000000", "important");

                info.el.querySelectorAll("*").forEach((el) => {
                    el.style.setProperty("color", "#000000", "important");
                });
            }
        },
        dateClick: function (info) {
            document.getElementById("formAgenda").reset();

            document.getElementById("agendaId").value = "";
            document.getElementById("judulModalAgenda").textContent =
                "Tambah Agenda";

            document.getElementById("tanggal_mulai").value = info.dateStr;
            document.getElementById("tanggal_selesai").value = info.dateStr;

            document.getElementById("hapusAgenda").hidden = true;

            const modal = new bootstrap.Modal(
                document.getElementById("modalAgenda"),
            );

            modal.show();
        },

        eventClick: function (info) {
            const event = info.event;

            // Jika event pesanan, buka halaman detail pesanan
            if (event.extendedProps.sumber === "pesanan") {
                info.jsEvent.preventDefault();
                window.location.href = event.url;
                return;
            }

            // Isi modal dengan data agenda
            document.getElementById("formAgenda").reset();

            document.getElementById("agendaId").value = event.id.replace(
                "agenda-",
                "",
            );

            document.getElementById("judulModalAgenda").textContent =
                "Edit Agenda";

            document.getElementById("judul").value = event.title;
            document.getElementById("jenis").value = event.extendedProps.jenis;

            document.getElementById("tanggal_mulai").value = event.startStr;

            document.getElementById("tanggal_selesai").value =
                event.extendedProps.selesai;

            document.getElementById("keterangan").value =
                event.extendedProps.keterangan || "";

            document.getElementById("hapusAgenda").hidden = false;

            const modal = new bootstrap.Modal(
                document.getElementById("modalAgenda"),
            );

            modal.show();
        },
        editable: true,
        eventDurationEditable: true,

        eventDrop: function (info) {
            perbaruiPosisiAgenda(info);
        },

        eventResize: function (info) {
            perbaruiPosisiAgenda(info);
        },
    });

    kalender.render();
    document
        .getElementById("tampilkanPesananDikirim")
        .addEventListener("change", function () {
            kalender.refetchEvents();
        });

    // Menyimpan agenda
    document
        .getElementById("formAgenda")
        .addEventListener("submit", async function (e) {
            e.preventDefault();

            const agendaId = document.getElementById("agendaId").value;
            const data = {
                judul: document.getElementById("judul").value,
                jenis: document.getElementById("jenis").value,
                tanggal_mulai: document.getElementById("tanggal_mulai").value,
                tanggal_selesai:
                    document.getElementById("tanggal_selesai").value,
                keterangan: document.getElementById("keterangan").value,
            };

            const url = agendaId
                ? `${kalenderEl.dataset.urlAgenda}/${agendaId}`
                : kalenderEl.dataset.urlSimpan;

            try {
                const response = await fetch(url, {
                    method: agendaId ? "PUT" : "POST",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                        "X-CSRF-TOKEN": document.querySelector(
                            'meta[name="csrf-token"]',
                        ).content,
                    },
                    body: JSON.stringify(data),
                });

                const hasil = await response.json();

                if (!response.ok) {
                    throw new Error(hasil.message || "Gagal menyimpan agenda.");
                }

                alert(hasil.message);

                bootstrap.Modal.getInstance(
                    document.getElementById("modalAgenda"),
                ).hide();

                kalender.refetchEvents();
            } catch (error) {
                alert(error.message);
            }
        });

    // Menghapus agenda
    document
        .getElementById("hapusAgenda")
        .addEventListener("click", async function () {
            const agendaId = document.getElementById("agendaId").value;

            if (!agendaId) {
                return;
            }

            if (!confirm("Yakin ingin menghapus agenda ini?")) {
                return;
            }

            try {
                const response = await fetch(
                    `${kalenderEl.dataset.urlAgenda}/${agendaId}`,
                    {
                        method: "DELETE",
                        headers: {
                            Accept: "application/json",
                            "X-CSRF-TOKEN": document.querySelector(
                                'meta[name="csrf-token"]',
                            ).content,
                        },
                    },
                );

                const hasil = await response.json();

                if (!response.ok) {
                    throw new Error(hasil.message || "Gagal menghapus agenda.");
                }

                alert(hasil.message);

                bootstrap.Modal.getInstance(
                    document.getElementById("modalAgenda"),
                ).hide();

                kalender.refetchEvents();
            } catch (error) {
                alert(error.message);
            }
        });
    // Mengirim perubahan posisi agenda ke Laravel
    async function perbaruiPosisiAgenda(info) {
        const event = info.event;

        if (event.extendedProps.sumber === "pesanan") {
            info.revert();
            return;
        }

        try {
            const response = await fetch(
                `/back-office/agenda/${event.id.replace("agenda-", "")}/geser`,
                {
                    method: "PATCH",
                    headers: {
                        "Content-Type": "application/json",
                        Accept: "application/json",
                        "X-CSRF-TOKEN": document.querySelector(
                            'meta[name="csrf-token"]',
                        ).content,
                    },
                    body: JSON.stringify({
                        start: event.startStr,
                        end: event.endStr,
                    }),
                },
            );

            const hasil = await response.json();

            if (!response.ok) {
                throw new Error(hasil.message || "Gagal memperbarui jadwal.");
            }

            alert(hasil.message);
        } catch (error) {
            info.revert();
            alert(error.message);
        }
    }
});
