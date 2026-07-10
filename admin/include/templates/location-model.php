<!-- ✅ LOCATION MODAL -->
<div class="modal fade" id="locationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Location</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="text" class="form-control mb-3" placeholder="Search location..." id="locationSearch">
                <div class="list-group" id="suggestedLocations">
                    <div class="text-center text-muted">Please select a city first.</div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-success w-100" data-bs-dismiss="modal">
                    CONTINUE
                </button>
            </div>
        </div>
    </div>
</div>

<script>
/* ===============================
   CONFIG
================================ */
const LOCATIONIQ_TOKEN = "pk.53210917284f3573cea99fc8a8516b1a";

/* ===============================
   DEFAULT CITY LOCATIONS
================================ */
const defaultCityLocations = {
    "1": [
        { name: "Chandni Chowk", pincode: "110006" },
        { name: "Dwarka", pincode: "110075" },
        { name: "Anand Vihar", pincode: "110092" }
    ],
    "2": [
        { name: "Bandra", pincode: "400050" },
        { name: "Andheri", pincode: "400053" },
        { name: "Colaba", pincode: "400005" }
    ],
    "3": [
        { name: "MG Road", pincode: "560001" },
        { name: "Whitefield", pincode: "560066" },
        { name: "Electronic City", pincode: "560100" }
    ]
};

/* ===============================
   ELEMENT REFERENCES
================================ */
const citySelect = document.getElementById("product_city");
const locationInput = document.getElementById("location");
const modalSearchInput = document.getElementById("locationSearch");
const suggestedLocations = document.getElementById("suggestedLocations");

/* ===============================
   INIT
================================ */
let selectedCityId = citySelect?.value || "";

if (selectedCityId) {
    loadDefaultLocations(selectedCityId);
} else {
    suggestedLocations.innerHTML =
        `<div class="text-center text-muted">Please select a city first.</div>`;
}

/* ===============================
   EVENTS
================================ */
citySelect?.addEventListener("change", function () {
    selectedCityId = this.value;
    locationInput.value = "";
    modalSearchInput.value = "";
    loadDefaultLocations(selectedCityId);
});

locationInput?.addEventListener("click", () => {
    if (!selectedCityId) return;
    new bootstrap.Modal(document.getElementById("locationModal")).show();
});

// Debounce input to prevent too many API calls
let searchTimeout;
modalSearchInput?.addEventListener("input", function () {
    clearTimeout(searchTimeout);
    const query = this.value.trim();
    searchTimeout = setTimeout(() => {
        if (query.length > 2) {
            fetchNearbyLocations(query);
        } else {
            loadDefaultLocations(selectedCityId);
        }
    }, 300);
});

/* ===============================
   FUNCTIONS
================================ */

// Load default locations for a city
function loadDefaultLocations(cityId) {
    suggestedLocations.innerHTML = "";

    const locations = defaultCityLocations[cityId] || [];
    if (!locations.length) {
        suggestedLocations.innerHTML =
            `<div class="text-center text-muted">No locations found.</div>`;
        return;
    }

    locations.forEach(loc => {
        createLocationButton(loc.name, loc.pincode);
    });
}

// Create a location button in the modal
function createLocationButton(name, pincode = "") {
    const btn = document.createElement("button");
    btn.type = "button";
    btn.className = "list-group-item list-group-item-action";

    btn.innerHTML = `
        <i class="bi bi-geo-alt-fill me-2"></i>
        ${name}
        ${pincode ? `<br><small class="text-muted">${pincode}</small>` : ""}
    `;

    btn.onclick = () => {
        locationInput.value = pincode ? `${name}, ${pincode}` : name;
        suggestedLocations.innerHTML = "";
        bootstrap.Modal.getInstance(
            document.getElementById("locationModal")
        ).hide();
    };

    suggestedLocations.appendChild(btn);
}

// Fetch locations from LocationIQ API
function fetchNearbyLocations(query) {
    suggestedLocations.innerHTML =
        `<div class="text-center text-muted">Searching nearby locations...</div>`;

    const cityName = citySelect.options[citySelect.selectedIndex]?.text || "";
    const searchQuery = `${query}, ${cityName}, India`;

    const url = `https://us1.locationiq.com/v1/search.php?key=${LOCATIONIQ_TOKEN}&q=${encodeURIComponent(searchQuery)}&format=json&addressdetails=1`;

    fetch(url)
        .then(res => res.json())
        .then(data => {
            suggestedLocations.innerHTML = "";

            if (!Array.isArray(data) || !data.length) {
                suggestedLocations.innerHTML =
                    `<div class="text-center text-muted">No results found.</div>`;
                return;
            }

            data.forEach(loc => {
                // Get the most meaningful name
                const name =
                    loc.address?.building ||
                    loc.address?.shop ||
                    loc.address?.road ||
                    loc.display_name.split(",")[0];

                const pin =
                    loc.address?.postcode || extractPincode(loc.display_name);

                createLocationButton(name, pin);
            });

            // Always append default city locations at the bottom
            (defaultCityLocations[selectedCityId] || []).forEach(loc =>
                createLocationButton(loc.name, loc.pincode)
            );
        })
        .catch(() => {
            suggestedLocations.innerHTML =
                `<div class="text-center text-danger">Error fetching locations.</div>`;
        });
}

// Helper: extract pincode from string
function extractPincode(text) {
    const match = text.match(/\b\d{5,6}\b/);
    return match ? match[0] : "";
}
</script>
