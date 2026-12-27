let peta;
let penanda;
let AdvancedMarkerElement;

async function initPetaToko() {
    const elemenPeta = document.getElementById("peta-toko");
    const inputLintang = document.getElementById("lintang");
    const inputBujur = document.getElementById("bujur");
    const inputZoom = document.getElementById("zoom");
    const pesanGagal = document.getElementById("peta-gagal");

    try {
        const { Map } = await google.maps.importLibrary("maps");
        const { AdvancedMarkerElement: Marker } =
            await google.maps.importLibrary("marker");

        AdvancedMarkerElement = Marker;

        const posisiAwal = {
            lat: Number(inputLintang.value),
            lng: Number(inputBujur.value),
        };

        peta = new Map(elemenPeta, {
            center: posisiAwal,
            zoom: Number(inputZoom.value),
            mapId: window.MAPS_MAP_ID || "DEMO_MAP_ID",
            gestureHandling: "cooperative",
        });

        penanda = new AdvancedMarkerElement({
            map: peta,
            position: posisiAwal,
            gmpDraggable: true,
            title: "Lokasi Toko",
        });

        penanda.addListener("dragend", (event) => {
            const posisi = event.latLng;

            inputLintang.value = posisi.lat().toFixed(7);
            inputBujur.value = posisi.lng().toFixed(7);
        });

        peta.addListener("click", (event) => {
            penanda.position = event.latLng;

            inputLintang.value = event.latLng.lat().toFixed(7);
            inputBujur.value = event.latLng.lng().toFixed(7);
        });

        peta.addListener("zoom_changed", () => {
            inputZoom.value = peta.getZoom();
        });

        function perbaruiPosisi() {
            const posisi = {
                lat: Number(inputLintang.value),
                lng: Number(inputBujur.value),
            };

            if (!Number.isFinite(posisi.lat) || !Number.isFinite(posisi.lng)) {
                return;
            }

            penanda.position = posisi;
            peta.panTo(posisi);
        }

        inputLintang.addEventListener("change", perbaruiPosisi);
        inputBujur.addEventListener("change", perbaruiPosisi);
    } catch (error) {
        console.error("Google Maps gagal dimuat:", error);
        pesanGagal.classList.remove("hidden");
        elemenPeta.innerHTML = "Peta gagal dimuat.";
    }
}

window.gm_authFailure = function () {
    document.getElementById("peta-gagal")?.classList.remove("hidden");
};
