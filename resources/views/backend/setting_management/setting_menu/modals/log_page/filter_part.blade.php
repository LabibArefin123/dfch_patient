 <div class="log-filter-section">
     <div class="log-filter-heading">
         <div>
             <h6><i class="fas fa-sliders-h"></i> Filter Logs</h6>
             <span>Choose a date range to find specific records.</span>
         </div>

         <button type="button" id="resetLogFilters" class="log-reset-btn">
             <i class="fas fa-undo"></i> Reset Filters
         </button>
     </div>

     <form id="logFilterForm" class="log-filter-form">

         <div class="log-filter-group">
             <label for="logRange">Date Range</label>

             <select name="range" id="logRange" class="form-control">
                 <option value="today" selected>Today</option>
                 <option value="yesterday">Yesterday</option>
                 <option value="7days">Past 7 Days</option>
                 <option value="1month">Past 1 Month</option>
                 <option value="2months">Past 2 Months</option>
                 <option value="3months">Past 3 Months</option>
                 <option value="6months">Past 6 Months</option>
                 <option value="1year">Past 1 Year</option>
                 <option value="all">All Logs</option>
                 <option value="custom">Custom Date Range</option>
             </select>
         </div>

         <div class="log-filter-group log-custom-date">
             <label for="logStartDate">Start Date</label>
             <input type="date" name="start_date" id="logStartDate" class="form-control" disabled>
         </div>

         <div class="log-filter-group log-custom-date">
             <label for="logEndDate">End Date</label>
             <input type="date" name="end_date" id="logEndDate" class="form-control" disabled>
         </div>

         <div class="log-filter-action">
             <button type="submit" class="log-filter-btn">
                 <i class="fas fa-search"></i>
                 Apply Filters
             </button>
         </div>

     </form>
 </div>
