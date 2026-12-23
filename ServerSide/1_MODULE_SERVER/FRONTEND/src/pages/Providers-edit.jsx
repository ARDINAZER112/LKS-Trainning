import { useState, useEffect } from 'react'
import '../assets/style.css'
import App from '../App'
import SideBar from '../components/SideBar'

export default App (
<body>
    <div class="app-layout">
                <SideBar/>
        <main class="main-content">
            <h1>Edit Provider</h1>

            <div class="card" style="max-width: 600px;">
                <form action="providers.html">
                    <div class="form-group">
                        <label for="provider-name">Provider Name</label>
                        {/* <input type="text" id="provider-name" value="FreshFoods Catering" required> */}
                    </div>

                    <div class="form-group">
                        <label for="provider-name">Provider Name</label>
                        {/* <input type="text" id="provider-name" placeholder="Enter company or provider name" required> */}
                    </div>

                    <div class="form-group">
                        <label for="contact-person">Contact Person</label>
                        {/* <input type="text" id="contact-person" placeholder="Budi Sudarsono" required> */}
                    </div>

                    <div class="form-group">
                        <label for="contact-phone">Phone Number</label>
                        {/* <input type="tel" id="contact-phone" placeholder="+628987654321" required> */}
                    </div>

                    <div class="form-group">
                        <label for="contact-email">Email</label>
                        {/* <input type="email" id="contact-email" placeholder="budi@sudarsono.com" required> */}
                    </div>

                    <div class="form-group">
                        <label for="address">Full Address</label>
                        <textarea id="address" placeholder="Enter complete operational address" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="address">Full Address</label>
                        <textarea id="address" required>Jl. Kebon Jeruk Raya No. 15, West Jakarta, 11530</textarea>
                    </div>

                    <div class="form-group">
                        <label for="status">Account Status</label>
                        <select id="status"
                            style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: inherit; font-size: 0.9375rem;">
                            <option value="active" selected>Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Provider</button>
                        <a href="providers.html" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
)