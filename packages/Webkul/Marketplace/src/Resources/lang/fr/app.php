<?php

return [
    'acl' => [
        'marketplace' => 'Marketplace',
        'vendors' => 'Vendors',
        'decide' => 'Approve / Reject Vendors',
        'verify' => 'Verify Documents',
        'products' => 'Products',
        'product-decide' => 'Approve / Reject Products',
        'orders' => 'Sub-orders',
        'order-intervene' => 'Cancel / Deliver / Refund Sub-orders',
        'payouts' => 'Payouts',
        'payouts-manage' => 'Release / Pay / Hold Payouts',
        'commission' => 'Commission Rules',
        'complaints' => 'Complaints & Disputes',
        'complaint-decide' => 'Decide Disputes',
        'rfqs' => 'Quote Requests',
    ],

    'layout' => [
        'menu' => 'Menu',
        'theme' => 'Toggle theme',
        'sign-out' => 'Sign out',
    ],

    'common' => [
        'save' => 'Save',
        'cancel' => 'Cancel',
        'next' => 'Next',
        'previous' => 'Previous',
        'all' => 'All',
        'showing' => 'Showing :from–:to of :total',
    ],

    'shop' => [
        'below-moq' => 'This product has a minimum order quantity of :moq pieces.',
        'vendor-shipments' => 'Shipments by vendor',
        'awaiting-hint' => 'Waiting for the vendor to accept (they have until :time).',
        'promised' => 'Accepted. The vendor promises to dispatch by :date.',
        'tracking' => 'Dispatched with :courier, AWB',
        'delivered-on' => 'Delivered on :date.',
        'rejected-hint' => 'The vendor couldn\'t take this order: :reason.',
        'cancelled-hint' => 'Cancelled.',
        'refund-due' => 'refund of :amount on its way',
        'cancel' => 'Cancel',
        'cancel-confirm' => 'Cancel this part of your order? You will get a full refund.',
        'cancel-reason' => 'Why do you want to cancel?',
        'request-cancel' => 'Request cancellation',
        'cancel-pending' => 'Cancellation requested. The vendor will decide shortly.',
        'confirm-delivery' => 'I received it',
        'gst-invoice' => 'GST invoice',
        'raise-issue' => 'Raise issue',
        'raise-hint' => 'You can raise an issue until :date. Add photos that show the problem.',
        'photos' => 'Photos (up to 4)',
        'submit-issue' => 'Submit issue',
        'complaint-raised' => 'The vendor has until :time to respond.',
        'complaint-disputed' => 'The ilabelkart team is reviewing this issue.',
        'complaint-refund' => 'Resolved with a refund of :amount.',
        'complaint-reprint' => 'Resolved with a reprint.',
        'complaint-rejected' => 'The ilabelkart team closed this issue without a refund or reprint.',
        'vendor-said' => 'Vendor: :note',
        'team-said' => 'ilabelkart team: :note',
    ],

    'rfq-statuses' => [
        'open' => 'Waiting for quotes',
        'quoted' => 'Quotes received',
        'accepted' => 'Accepted',
        'ordered' => 'Order created',
        'expired' => 'Expired',
        'closed' => 'Closed',
    ],

    'quote-statuses' => [
        'submitted' => 'Sent',
        'accepted' => 'Accepted',
        'declined' => 'Not selected',
        'withdrawn' => 'Withdrawn',
    ],

    'rfq' => [
        'menu' => 'Quote requests',
        'portal' => 'Buyer',
        'title' => 'Quote requests',
        'subtitle' => 'Custom and bulk orders. Matching vendors send a price and lead time; accept the best one to order.',
        'create-subtitle' => 'We send this to every vendor whose machines and materials fit. Quotes come in for :days days.',
        'empty' => 'No quote requests here',
        'nav' => [
            'new' => 'Request a quote',
            'requests' => 'My quote requests',
            'orders' => 'My orders',
            'store' => 'Back to store',
        ],
        'spec' => 'Specification',
        'requested-on' => 'Requested :date',
        'print-method' => 'Print method',
        'any' => 'Any',
        'colors' => 'Colours',
        'quantity' => 'Quantity (pcs)',
        'quantity-hint' => 'At least 100 pieces.',
        'needed-by' => 'Needed by',
        'artwork' => 'Artwork',
        'artwork-hint' => 'PDF, AI, EPS, SVG, PNG, JPG or ZIP, up to 20 MB each, 5 files.',
        'width' => 'Width (mm)',
        'height' => 'Height (mm)',
        'description-placeholder' => 'e.g. Brand logo on black satin, 4 colours, ultrasonic cut, folded for a centre-fold neck label.',
        'send' => 'Send request',
        'vendors' => 'Vendors',
        'quotes' => 'Quotes',
        'closes' => 'Closes',
        'compare' => 'Compare quotes',
        'no-quotes' => 'No quotes yet. You will get an email as each vendor quotes.',
        'unit-price' => 'Price / pc',
        'unit-price-hint' => 'Per piece, before GST, for the full quantity.',
        'valid-until' => 'Valid until',
        'valid-days' => 'Valid for (days)',
        'lowest' => 'Lowest',
        'accept' => 'Accept & order',
        'accept-confirm' => 'Accept the quote from :vendor for :total and go to checkout?',
        'gst-note' => 'Prices are before GST. GST and shipping are added at checkout.',
        'close' => 'Close request',
        'close-confirm' => 'Close this request? Vendors can no longer quote.',
        'receiving-hint' => 'Sent to :count matching vendor(s). Quotes close :time.',
        'accepted-hint' => 'Quote accepted. Complete checkout to place the order.',
        'go-checkout' => 'Go to checkout',
        'ordered-hint' => 'Your order has been placed and the vendor has started work.',
        'view-order' => 'View order',
        'product-name' => 'Custom :type :size (:reference)',
        'vendor-title' => 'Quote requests',
        'vendor-subtitle' => 'Buyers\' custom orders that match your capabilities. Send a price and lead time, or pass.',
        'vendor-empty-hint' => 'Requests appear here when a buyer asks for something your capabilities cover.',
        'your-quote' => 'Your quote',
        'update-quote' => 'Update your quote',
        'send-quote' => 'Send quote',
        'note' => 'Note to the buyer',
        'note-placeholder' => 'e.g. Includes one round of artwork proofs.',
        'pass' => 'Pass on this request',
        'pass-placeholder' => 'Reason (optional)',
        'confirm-pass' => 'Pass',
        'passed' => 'You passed on :date. You can still send a quote while the request is open.',
        'won-hint' => 'The buyer accepted your quote. The order appears in Orders, already accepted, once they check out.',

        'filters' => [
            'to-answer' => 'To answer',
            'quoted' => 'Quoted',
            'won' => 'Won',
            'closed' => 'Closed',
        ],

        'flash' => [
            'created' => 'Request sent to :count matching vendor(s).',
            'no-vendors' => 'No vendor\'s capabilities match this request yet. The ilabelkart team can see it and will reach out.',
            'quoted' => 'Quote sent to the buyer.',
            'passed' => 'You passed on this request.',
            'closed' => 'Request closed.',
        ],

        'errors' => [
            'not-invited' => 'You were not invited to quote on this request.',
            'not-receiving' => 'This request is no longer taking quotes.',
            'quote-not-valid' => 'This quote has expired or is no longer available.',
            'vendor-inactive' => 'This vendor can\'t take orders right now.',
            'not-accepted' => 'Accept a quote first.',
            'not-your-quote' => 'This product was made for another buyer\'s quote.',
        ],
    ],

    'complaint-statuses' => [
        'raised' => 'Vendor review',
        'disputed' => 'Disputed',
        'resolved' => 'Resolved',
        'rejected' => 'Closed',
    ],

    'complaints' => [
        'title' => 'Returns & Issues',
        'vendor-subtitle' => 'Buyers can raise an issue within the return window. Respond within :hours hours or it goes to the ilabelkart team.',
        'empty' => 'No issues here',
        'reference' => 'Reference',
        'reason' => 'Reason',
        'affected' => 'Pieces affected',
        'wants' => 'Buyer wants',
        'respond-by' => 'Respond :time',
        'issue-open' => 'Issue open',
        'buyer-says' => 'What the buyer reported',
        'raised-on' => 'Raised :date',
        'sub-order' => 'Sub-order',
        'description' => 'Description',
        'photo' => 'Photo :number',
        'vendor-response-accept' => 'Vendor accepted on :date',
        'vendor-response-dispute' => 'Vendor disputed on :date',
        'auto-escalated' => 'The vendor didn\'t respond in time, so this went to the ilabelkart team automatically.',
        'outcome' => 'Outcome',
        'resolved-by' => 'Decided :by on :date',
        'refund-of' => 'refund of :amount',
        'team-note' => 'ilabelkart team:',
        'reprint-sent' => 'Reprint sent with :courier, AWB :awb, on :date.',
        'open-order' => 'Open sub-order',
        'accept-with' => 'Accept with',
        'refund-amount' => 'Refund amount',
        'refund-hint' => 'Suggested from the pieces affected. At most :max.',
        'accept' => 'Accept',
        'accept-hint' => 'A refund goes back to the buyer and is deducted from the vendor\'s next payout. A reprint is shipped by the vendor at their cost.',
        'dispute' => 'Dispute',
        'dispute-reason' => 'Why you disagree',
        'dispute-placeholder' => 'e.g. Dispatch photos show the right size; the buyer\'s ruler starts at 5 mm.',
        'send-to-team' => 'Send to the ilabelkart team',
        'with-team' => 'The ilabelkart team is reviewing this dispute and will decide.',
        'send-reprint' => 'Send the reprint',
        'reprint-dispatched' => 'Reprint dispatched',

        'reasons' => [
            'wrong_size' => 'Wrong size',
            'print_quality' => 'Print quality',
            'damaged' => 'Damaged',
            'short_quantity' => 'Short quantity',
            'other' => 'Other',
        ],

        'resolutions' => [
            'refund' => 'Refund',
            'reprint' => 'Reprint',
            'rejected' => 'No refund',
        ],

        'flash' => [
            'raised' => 'Issue raised. The vendor will respond shortly.',
            'accepted' => 'Issue resolved. The buyer has been notified.',
            'disputed' => 'Sent to the ilabelkart team for a decision.',
            'decided' => 'Decision saved. The buyer and vendor have been notified.',
            'refunded' => 'Refund marked as paid.',
            'reprint-dispatched' => 'Reprint tracking sent to the buyer.',
        ],

        'errors' => [
            'cannot-raise' => 'An issue can only be raised on a delivered order within the return window, one at a time.',
            'qty-too-large' => 'You can\'t report more pieces than were ordered.',
            'invalid-transition' => 'That action isn\'t possible while the issue is :status.',
            'invalid-resolution' => 'Choose a refund or a reprint.',
            'refund-too-large' => 'The refund can be at most :amount.',
            'no-reprint' => 'There is no reprint waiting to be sent.',
        ],
    ],

    'payout-statuses' => [
        'in_cycle' => 'In payout cycle',
        'processing' => 'Processing',
        'paid' => 'Paid',
        'on_hold' => 'On hold',
    ],

    'configuration' => [
        'title' => 'Marketplace',
        'info' => 'Commission, TDS, payouts and order rules for vendors.',

        'settings' => [
            'title' => 'Marketplace settings',
            'info' => 'Commission, TDS, return window, payout cycle and order acceptance time.',
        ],

        'commission' => [
            'title' => 'Commission & TDS',
            'info' => 'Default rates. Category and vendor rates are set in the Approver console.',
            'default-rate' => 'Default commission (%)',
            'tds-rate' => 'TDS under section 194-O (%)',
        ],

        'payouts' => [
            'title' => 'Payouts',
            'info' => 'When delivered orders become payable and how often payouts are created.',
            'return-window' => 'Return window after delivery (days)',
            'cycle' => 'Payout cycle',
            'weekday' => 'Payout day',

            'cycles' => [
                'weekly' => 'Weekly',
                'biweekly' => 'Every two weeks',
                'monthly' => 'Monthly (1st)',
            ],
        ],

        'orders' => [
            'title' => 'Orders',
            'info' => 'How long vendors have to accept a new order before it is auto-rejected.',
            'accept-within' => 'Order accept time limit (hours)',
            'complaint-response' => 'Complaint response time limit (hours)',
            'rfq-expiry' => 'Quote requests stay open for (days)',
        ],

        'weekdays' => [
            'monday' => 'Monday',
            'tuesday' => 'Tuesday',
            'wednesday' => 'Wednesday',
            'thursday' => 'Thursday',
            'friday' => 'Friday',
        ],
    ],

    'settlements' => [
        'title' => 'Settlements',
        'vendor-subtitle' => 'Orders become payable :days days after delivery. Commission and TDS are deducted before payout.',
        'bank-warning' => 'Payouts go only to a verified bank account. Yours isn\'t verified yet, so payouts will be held.',
        'on-hold-warning' => ':count payout(s) worth :amount are on hold. Check the reason on each payout.',
        'next-payout' => 'Eligible for the next payout',
        'next-payout-hint' => 'Return window over. These go into the next payout cycle.',
        'payouts' => 'Payouts',
        'no-payouts' => 'No payouts yet',
        'line' => 'Line',
        'lines' => 'Orders in this payout',
        'line-order' => 'Sub-order :number',
        'line-refund' => 'Refund on :reference (sub-order :number)',
        'adjustment' => 'Adjustment by the ilabelkart team',
        'eligible-on' => 'Eligible on',
        'gross' => 'Order amount',
        'commission' => 'Commission',
        'tds' => 'TDS',
        'net' => 'Net',
        'order-amount' => 'Order amount',
        'adjustments' => 'Adjustments',
        'net-payout' => 'Net payout',
        'summary' => 'Calculation',
        'reference' => 'Reference',
        'cycle-date' => 'Cycle date',
        'cycle-of' => 'Payout cycle of :date',
        'orders' => 'Lines',
        'utr' => 'UTR number',
        'transfer' => 'Bank transfer',
        'released' => 'Released',
        'paid-on' => 'Paid on',
        'held' => 'On hold:',
        'download-statement' => 'Download statement',

        'tiles' => [
            'in-window' => 'In return window',
            'in-window-caption' => ':count delivered order(s), not yet payable',
            'eligible' => 'Eligible, next payout',
            'eligible-caption' => ':count line(s), after commission and TDS',
            'processing' => 'In payout',
            'processing-caption' => 'Being reviewed or transferred',
            'paid' => 'Paid this month',
            'paid-caption' => 'Transferred to your bank',
        ],

        'flash' => [
            'cycle' => 'Payout cycle created :count payout(s).',
            'released' => 'Payout released for bank transfer.',
            'paid' => 'Payout marked as paid. The vendor has been notified.',
            'held' => 'Payout put on hold. The vendor has been notified.',
            'resumed' => 'Payout is back in the cycle.',
            'adjustment' => 'Adjustment added to the vendor\'s next payout.',
            'refunded' => 'Refund issued on the buyer\'s order.',
            'rule-saved' => 'Category commission saved.',
            'rule-deleted' => 'Category commission removed.',
            'vendor-rate-saved' => 'Vendor commission saved.',
        ],

        'errors' => [
            'bank-unverified' => 'The vendor\'s bank account isn\'t verified, so the payout can\'t be released.',
            'invalid-transition' => 'That action isn\'t possible while the payout is :status.',
            'no-refund-due' => 'There is no refund due on this sub-order.',
            'nothing-to-refund' => 'Nothing on this sub-order was invoiced, so there is nothing to refund.',
        ],
    ],

    'sub-order-statuses' => [
        'awaiting' => 'Awaiting',
        'accepted' => 'Accepted',
        'in_production' => 'In Production',
        'dispatched' => 'Dispatched',
        'delivered' => 'Delivered',
        'rejected' => 'Rejected',
        'cancelled' => 'Cancelled',
    ],

    'rejection-reasons' => [
        'no_stock' => 'Not enough stock',
        'cannot_meet_date' => 'Can\'t meet the delivery date',
        'artwork_issue' => 'Problem with the artwork',
        'pricing_error' => 'Pricing error',
        'other' => 'Other',
        'auto_timeout' => 'Not accepted within the time limit',
    ],

    'orders' => [
        'title' => 'Orders',
        'vendor-subtitle' => 'Accept or reject new orders within :hours hours, then dispatch by the promised date.',
        'search' => 'Search order #, email or AWB',
        'empty' => 'No orders here',
        'sub-order' => 'Sub-order',
        'sub-order-number' => 'Sub-order :number',
        'buyer' => 'Buyer',
        'qty' => 'Qty',
        'price' => 'Price / pc',
        'total' => 'Total',
        'subtotal' => 'Subtotal',
        'discount' => 'Discount',
        'tax' => 'GST',
        'shipping' => 'Shipping share',
        'deadline' => 'Deadline',
        'items' => 'Items',
        'items-count' => ':count pcs',
        'ship-to' => 'Ship to',
        'late' => 'Late',
        'cancel-requested' => 'Cancel requested',
        'refund-due' => 'Refund due',
        'accept-by' => 'Accept :time',
        'promised-by' => 'Promised by :date',
        'respond' => 'Respond',
        'accept' => 'Accept order',
        'accept-hint' => 'Stock is reserved and the promised date is set from your lead time.',
        'reject' => 'Reject',
        'reject-reason' => 'Reason',
        'reject-note' => 'Note to the buyer',
        'confirm-reject' => 'Reject and refund the buyer',
        'start-production' => 'Mark In Production',
        'dispatch-now' => 'Dispatch Now',
        'courier' => 'Courier',
        'awb' => 'Tracking (AWB) number',
        'packages' => 'Packages',
        'packages-count' => ':count package(s)',
        'invoice-number' => 'Invoice number',
        'invoice-file' => 'GST invoice (PDF or image)',
        'download-invoice' => 'Download GST invoice',
        'late-hint' => 'The promised date (:date) has passed. Late dispatch is reported to the ilabelkart team and affects your ranking.',
        'cancel-request-title' => 'The buyer asked to cancel:',
        'approve-cancel' => 'Approve cancellation',
        'approve-cancel-confirm' => 'Cancel this sub-order and return the stock?',
        'decline-cancel' => 'Decline',
        'by-buyer' => 'by the buyer',
        'by-vendor' => 'by the vendor',
        'by-admin' => 'by the ilabelkart team',
        'by-system' => 'automatically',

        'timeline' => [
            'placed' => 'Order placed',
            'accepted' => 'Accepted',
            'in-production' => 'In production',
            'dispatched' => 'Dispatched',
            'delivered' => 'Delivered',
            'rejected' => 'Rejected',
            'cancelled' => 'Cancelled',
        ],

        'flash' => [
            'accepted' => 'Order accepted. Stock has been reserved.',
            'rejected' => 'Order rejected. The buyer has been notified.',
            'in-production' => 'Marked as in production.',
            'dispatched' => 'Dispatched. The buyer has the tracking details.',
            'delivered' => 'Marked as delivered.',
            'cancelled' => 'Sub-order cancelled.',
            'cancel-requested' => 'Cancellation requested. The vendor will decide.',
            'cancel-declined' => 'Cancellation request declined.',
        ],

        'errors' => [
            'invalid-transition' => 'That action isn\'t possible while the order is :status.',
            'already-requested' => 'A cancellation request is already open.',
            'no-request' => 'There is no open cancellation request.',
            'already-accepted' => 'A vendor has already accepted part of this order. Request cancellation for each vendor shipment below instead.',
        ],
    ],

    'product-statuses' => [
        'draft' => 'Draft',
        'pending' => 'Pending',
        'revision' => 'Revision pending',
        'rejected' => 'Rejected',
        'live' => 'Live',
        'paused' => 'Paused',
    ],

    'label-types' => [
        'woven_label' => 'Woven label',
        'printed_label' => 'Printed label',
        'care_label' => 'Care label',
        'size_label' => 'Size label',
        'hang_tag' => 'Hang tag',
        'sticker' => 'Sticker',
        'heat_transfer' => 'Heat transfer',
        'patch' => 'Patch',
        'barcode_label' => 'Barcode label',
        'rfid_tag' => 'RFID tag',
    ],

    'finishes' => [
        'matte' => 'Matte',
        'gloss' => 'Gloss',
        'satin' => 'Satin',
        'laser_cut' => 'Laser cut',
        'ultrasonic_cut' => 'Ultrasonic cut',
        'folded' => 'Folded',
        'die_cut' => 'Die cut',
    ],

    'auth' => [
        'back' => 'Back',

        'hero' => [
            'title-start' => 'India\'s Premier',
            'title-accent' => 'Label',
            'title-end' => 'Marketplace',
            'lead' => 'Woven labels, printed tags, care labels and packaging from verified Indian manufacturers, with GST-compliant invoicing.',

            'features' => [
                'verified' => [
                    'title' => 'Verified vendors only',
                    'body' => 'Every vendor passes KYC, bank and certificate checks before selling.',
                ],

                'orders' => [
                    'title' => 'One cart, many vendors',
                    'body' => 'Orders split into vendor sub-orders, with a GST invoice for each vendor.',
                ],

                'payouts' => [
                    'title' => 'Protected payouts',
                    'body' => 'Vendor money is released only after delivery and once the return window closes.',
                ],
            ],
        ],

        'fields' => [
            'email' => 'Email',
            'work-email' => 'Work email',
            'password' => 'Password',
            'new-password' => 'New password',
            'confirm-password' => 'Confirm password',
            'password-hint' => 'Min 8 characters, with an uppercase letter, a lowercase letter and a number.',
            'company-name' => 'Company name',
            'gstin-optional' => 'GSTIN (optional)',
            'gstin-hint' => '15 characters, e.g. 27AABCR1234F1Z5',
            'name' => 'Contact name',
            'mobile' => 'Mobile number',
        ],

        'login' => [
            'title' => 'Sign in',
            'subtitle' => 'One login for buyers and vendors. We detect your role automatically.',
            'forgot' => 'Forgot password?',
            'remember' => 'Keep me signed in',
            'submit' => 'Sign in',
            'new-here' => 'New here?',
            'buyer-account' => 'Create a buyer account',
            'or' => 'or',
            'become-vendor' => 'become a vendor',
            'team' => 'ilabelkart team?',
            'admin-console' => 'Open the Admin console',
            'invalid' => 'The email or password is incorrect.',
            'throttled' => 'Too many attempts. Try again in :seconds seconds.',
            'deactivated' => 'This account has been deactivated. Contact your account owner.',
            'welcome' => 'Welcome, :name',
        ],

        'register' => [
            'title' => 'Become a vendor',
            'subtitle' => 'Create your vendor account, then complete onboarding to start selling.',
            'as-buyer' => 'I\'m a buyer',
            'as-vendor' => 'I\'m a vendor',
            'terms' => 'I agree to the ilabelkart vendor terms and privacy policy.',
            'submit' => 'Create vendor account',
            'have-account' => 'Already registered?',
        ],

        'verify' => [
            'title' => 'Verify your email and mobile',
            'subtitle' => 'We sent a one-time code to each. Enter both codes to continue to onboarding.',
            'email' => 'Email address',
            'mobile' => 'Mobile number',
            'code' => 'Verification code',
            'submit' => 'Verify',
            'resend' => 'Resend code',
            'verified' => 'Verified',
            'sent-email' => 'A new code was sent to your email.',
            'sent-mobile' => 'A new code was sent to your mobile.',
            'verified-email' => 'Email verified.',
            'verified-mobile' => 'Mobile verified.',
            'complete' => 'You\'re verified. Let\'s finish onboarding.',
            'invalid' => 'That code is incorrect or has expired. Request a new one.',
            'wait' => 'Please wait :seconds seconds before requesting another code.',
        ],

        'forgot' => [
            'title' => 'Reset your password',
            'subtitle' => 'Enter your vendor account email and we\'ll send you a reset link.',
            'submit' => 'Send reset link',
            'sent' => 'If that email belongs to a vendor account, a reset link is on its way.',
            'buyers' => 'Buying on ilabelkart?',
            'buyers-link' => 'Reset your buyer password',
        ],

        'reset' => [
            'title' => 'Choose a new password',
            'submit' => 'Update password',
            'done' => 'Password updated. Sign in with your new password.',
        ],
    ],

    'vendor-statuses' => [
        'onboarding' => 'Onboarding',
        'under_review' => 'Under Review',
        'changes_requested' => 'Changes Requested',
        'rejected' => 'Rejected',
        'active' => 'Active',
        'warning' => 'Warning',
        'suspended' => 'Suspended',
        'blocked' => 'Blocked',
    ],

    'review-statuses' => [
        'pending' => 'Pending',
        'verified' => 'Verified',
        'rejected' => 'Rejected',
        'expired' => 'Expired',
    ],

    'step-statuses' => [
        'not_started' => 'Not started',
        'in_progress' => 'In progress',
        'done' => 'Done',
        'locked' => 'After approval',
    ],

    'document-types' => [
        'pan' => 'PAN card',
        'gst' => 'GST certificate',
        'cancelled_cheque' => 'Cancelled cheque',
        'msme' => 'MSME / Udyam certificate',
    ],

    'certificate-types' => [
        'oeko_tex' => 'OEKO-TEX',
        'fsc' => 'FSC',
        'iso_9001' => 'ISO 9001',
        'gots' => 'GOTS',
        'other' => 'Other',
    ],

    'business-types' => [
        'proprietorship' => 'Proprietorship',
        'partnership' => 'Partnership',
        'llp' => 'LLP',
        'private_limited' => 'Private Limited',
        'public_limited' => 'Public Limited',
    ],

    'print-methods' => [
        'woven' => 'Woven',
        'printed_satin' => 'Printed satin',
        'heat_transfer' => 'Heat transfer',
        'screen_print' => 'Screen print',
        'offset' => 'Offset',
        'flexo' => 'Flexo',
        'digital' => 'Digital',
        'rfid' => 'RFID',
    ],

    'materials' => [
        'polyester' => 'Polyester',
        'satin' => 'Satin',
        'cotton' => 'Cotton',
        'nylon_taffeta' => 'Nylon taffeta',
        'paper_board' => 'Paper board',
        'kraft' => 'Kraft',
        'pvc' => 'PVC',
        'tpu' => 'TPU',
    ],

    'vendor' => [
        'portal' => 'Vendor Portal',

        'nav' => [
            'dashboard' => 'Dashboard',
            'onboarding' => 'Onboarding',
            'kyc' => 'KYC & Docs',
            'complaints' => 'Returns & Issues',
            'rfqs' => 'Quote requests',
            'capabilities' => 'Capabilities',
            'catalog' => 'My Catalog',
            'orders' => 'Orders',
            'settlements' => 'Settlements',
            'locked' => 'Unlocks once your account is approved',
        ],

        'dashboard' => [
            'title' => 'Dashboard',
            'greeting' => 'Hello, :name',
            'open-onboarding' => 'Open onboarding',
            'action-needed' => 'Action needed',
            'all-clear' => 'Nothing needs your attention right now.',
            'recent-sub-orders' => 'Recent sub-orders',
            'view-all' => 'View all →',
            'no-orders' => 'No orders yet',
            'no-orders-hint' => 'Sub-orders appear here once buyers order your live products.',

            'not-live' => [
                'title' => 'You can\'t sell yet.',
                'onboarding' => 'Complete the onboarding checklist and submit it for approval.',
                'under_review' => 'Your application is with the ilabelkart team for review.',
                'changes_requested' => 'The ilabelkart team asked for changes. Update your details and resubmit.',
                'rejected' => 'Your application was rejected. Fix the issues and resubmit.',
                'suspended' => 'Your account is suspended. Contact the ilabelkart team.',
                'blocked' => 'Your account is blocked. Contact the ilabelkart team.',
                'active' => '',
                'warning' => '',
            ],

            'stats' => [
                'earnings' => 'Earnings this month',
                'earnings-caption' => 'Accepted orders, before commission and TDS',
                'onboarding' => 'Onboarding',
                'new-orders' => 'New orders',
                'new-orders-caption' => 'Waiting for you to accept',
                'late-dispatch' => 'Late dispatch',
                'late-dispatch-caption' => 'Past the promised date',
                'low-stock' => 'Low stock',
                'low-stock-caption' => 'Below the reorder level',
                'certificates-expiring' => 'Certificates expiring',
                'certificates-expiring-caption' => 'Within the next 30 days',
                'awaiting-approval' => 'Awaiting approval',
                'awaiting-approval-caption' => 'Items with the ilabelkart team',
                'catalog-live' => 'Catalog live',
                'catalog-live-caption' => 'Products buyers can see',
                'catalog-breakdown' => ':pending pending · :rejected need changes',
            ],

            'actions' => [
                'application-changes_requested' => 'The team asked for changes to your application',
                'application-rejected' => 'Your application was rejected',
                'certificate-expired' => ':type certificate expired',
                'certificate-expiring' => ':type certificate expires in :days days',
                'document-rejected' => ':type was rejected',
                'bank-rejected' => 'Bank details were rejected',
                'finish-onboarding' => 'Finish onboarding',
                'progress' => ':progress% of required steps done',
                'product-revision' => ':product needs changes',
                'product-rejected' => ':product was rejected',
                'low-stock' => 'Low stock: :product',
                'stock-left' => ':stock left · reorder level :level',
                'new-order' => 'New order :number',
                'complaint' => 'Buyer raised issue :reference',
                'respond-by' => 'Respond :time or it goes to the ilabelkart team',
                'accept-by' => 'Accept or reject :time',
                'cancel-request' => 'Buyer wants to cancel :number',
                'late' => 'Late dispatch: :number',
                'promised' => 'Promised by :date',
            ],

            'buttons' => [
                'fix' => 'Fix',
                'renew' => 'Renew',
                're-upload' => 'Re-upload',
                'submit' => 'Submit',
                'continue' => 'Continue',
                'edit-spec' => 'Edit Spec',
                'restock' => 'Restock',
                'review' => 'Review',
                'respond' => 'Respond',
                'dispatch' => 'Dispatch',
            ],
        ],

        'onboarding' => [
            'title' => 'Onboarding',
            'subtitle' => 'Complete each step, then submit your application for approval.',
            'progress' => 'Required steps done',
            'submit' => 'Submit for Approval',
            'submit-hint' => 'Complete every required step to submit.',
            'submitted' => 'Application submitted. We\'ll email you once it\'s reviewed.',
            'incomplete' => 'Complete every required step before submitting.',
            'under-review' => 'Submitted on :date. The ilabelkart team is reviewing your application.',
            'approved' => 'Your account is approved and active.',
            'note-from-team' => 'Note from the ilabelkart team:',
            'optional' => 'Optional',
            'start' => 'Start',
            'edit' => 'Edit',

            'steps' => [
                'company' => [
                    'title' => 'Company details',
                    'description' => 'Legal name, GSTIN, PAN and registered address.',
                ],

                'kyc' => [
                    'title' => 'KYC documents',
                    'description' => 'PAN, GST certificate and cancelled cheque. MSME is optional.',
                ],

                'bank' => [
                    'title' => 'Bank details',
                    'description' => 'The account your payouts are sent to.',
                ],

                'capabilities' => [
                    'title' => 'Capabilities',
                    'description' => 'Print methods, materials, capacity and lead time.',
                ],

                'certificates' => [
                    'title' => 'Certificates',
                    'description' => 'OEKO-TEX, FSC, ISO 9001, GOTS and others.',
                ],

                'first-product' => [
                    'title' => 'First product',
                    'description' => 'Add your first product once your account is approved.',
                ],
            ],
        ],

        'company' => [
            'title' => 'Company details',
            'subtitle' => 'These details appear on your invoices and are checked during KYC.',
            'legal-name' => 'Legal name (as on GST certificate)',
            'business-type' => 'Business type',
            'phone' => 'Business phone',
            'gstin' => 'GSTIN',
            'pan' => 'PAN',
            'address-line1' => 'Address line 1',
            'address-line2' => 'Address line 2',
            'city' => 'City',
            'state' => 'State',
            'pincode' => 'PIN code',
            'website' => 'Website',
            'about' => 'About the company',
            'saved' => 'Company details saved.',
        ],

        'kyc' => [
            'title' => 'KYC & Docs',
            'subtitle' => 'Documents, bank details and certificates checked by the ilabelkart team.',
            'documents' => 'KYC documents',
            'documents-hint' => 'PDF, JPG or PNG, up to 5 MB each.',
            'not-uploaded' => 'Not uploaded yet',
            'number' => 'Document number',
            'file' => 'File',
            'file-hint' => 'PDF, JPG or PNG, up to 5 MB.',
            'upload' => 'Upload',
            're-upload' => 'Re-upload',
            'document-uploaded' => 'Document uploaded and sent for verification.',
            'rejected-reason' => 'Rejected: :reason',
            'bank' => 'Bank details',
            'bank-hint' => 'Payouts go only to a verified account.',
            'account-holder' => 'Account holder name',
            'account-number' => 'Account number',
            'confirm-account-number' => 'Confirm account number',
            'on-file' => 'On file: :number',
            'ifsc' => 'IFSC',
            'bank-name' => 'Bank name',
            'branch' => 'Branch',
            'save-bank' => 'Save bank details',
            'bank-saved' => 'Bank details saved and sent for verification.',
            'bank-change-warning' => 'Changing verified bank details puts payouts on hold until the new account is verified.',
            'certificates' => 'Certificates',
            'certificates-hint' => 'Products that need a certificate are hidden when it expires.',
            'no-certificates' => 'No certificates uploaded',
            'add-certificate' => 'Add certificate',
            'certificate-type' => 'Certificate',
            'certificate-number' => 'Certificate number',
            'issued-on' => 'Issue date',
            'expires-on' => 'Expiry date',
            'submit-certificate' => 'Submit for verification',
            'certificate-saved' => 'Certificate sent for verification.',
            'valid-until' => 'Valid until :date',
            'expires-in' => 'Expires in :days days. Renew it to keep your products visible.',
            'renew' => 'Renew',
        ],

        'catalog' => [
            'title' => 'My Catalog',
            'subtitle' => 'Products you sell. Each one is checked by the ilabelkart team before buyers can see it.',
            'add' => 'Add Product',
            'search' => 'Search name or SKU',
            'empty' => 'No products here',
            'empty-hint' => 'Add your first product and submit it for approval.',
            'product' => 'Product',
            'spec' => 'Spec',
            'moq' => 'MOQ',
            'moq-long' => 'Minimum order quantity (pcs)',
            'moq-summary' => 'MOQ :qty pcs',
            'price-from' => 'From / pc',
            'stock' => 'Stock',
            'stock-long' => 'Stock on hand (pcs)',
            'status' => 'Status',
            'edit-spec' => 'Edit Spec',
            'edit-title' => 'Edit product',
            'form-subtitle' => 'Save as a draft anytime, or submit it for approval.',
            'name' => 'Product name',
            'name-placeholder' => 'e.g. Woven satin neck label, 40 × 20 mm',
            'sku' => 'SKU',
            'sku-hint' => 'Letters, numbers and hyphens.',
            'category' => 'Category',
            'label-type' => 'Label type',
            'material' => 'Material',
            'size' => 'Size',
            'size-hint' => 'Width × height, as printed on the spec sheet.',
            'finish' => 'Finish',
            'description' => 'Description',
            'pricing-hint' => 'Prices per piece, excluding GST.',
            'tiers' => 'Price tiers',
            'tiers-hint' => 'The first tier must equal the MOQ. Larger quantities may not cost more per piece.',
            'tier-qty' => 'From quantity (pcs)',
            'tier-price' => 'Price per piece',
            'tier-total' => 'Order value',
            'reorder-level' => 'Reorder level (pcs)',
            'reorder-hint' => 'You get a Low Stock alert at or below this level.',
            'required-certificate' => 'Requires certificate',
            'required-certificate-hint' => 'The product is hidden from buyers while this certificate is missing or expired.',
            'no-certificate' => 'None',
            'remove-photo' => 'Remove',
            'photos-hint' => 'Up to :max photos, JPG/PNG/WebP, 4 MB each. At least one is needed to submit.',
            'photos-drop' => 'Choose photos that show the label at its real size.',
            'save-draft' => 'Save as Draft',
            'submit' => 'Submit for Approval',
            'draft-saved' => 'Draft saved. Only you can see it.',
            'submitted' => 'Submitted for approval.',
            'locked' => 'This product is under review and can\'t be edited until the team decides.',
            'published-needs-submit' => 'A live product\'s changes must be submitted for approval.',
            'published-edit-hint' => 'Buyers keep seeing the current version until the team approves your changes.',
            'pending-hint' => 'Submitted on :date. The ilabelkart team is reviewing it.',
            'still-live' => 'Live version shown',
            'hidden' => 'Hidden',
            'hidden-hint' => 'Hidden from buyers because the required certificate is missing or expired.',
            'low-stock' => 'Low stock',
            'out-of-stock' => 'Out of stock',
            'pause' => 'Pause',
            'resume' => 'Resume',
            'paused' => 'Product paused and hidden from buyers.',
            'resumed' => 'Product is live again.',
            'invalid-transition' => 'That action isn\'t available for this product right now.',
            'restock' => 'Update stock',
            'restocked' => 'Stock updated.',
            'new-stock' => 'New stock quantity (pcs)',
            'new-stock-hint' => 'The total you now have on hand, not the amount added.',
            'delete' => 'Delete',
            'delete-confirm' => 'Delete this product? This cannot be undone.',
            'deleted' => 'Product deleted.',
            'cannot-delete' => 'A product that has been live can\'t be deleted. Pause it instead.',
            'history' => 'History',
            'created' => 'Created',
            'submitted-at' => 'Submitted for approval',
            'reviewed-at' => 'Reviewed',
            'published-at' => 'First went live',

            'sections' => [
                'basics' => 'Product details',
                'pricing' => 'MOQ & pricing',
                'stock' => 'Stock & lead time',
                'photos' => 'Photos',
            ],

            'errors' => [
                'tier-moq' => 'The smallest price tier must equal the MOQ.',
                'tier-duplicate' => 'Each price tier needs a different quantity.',
                'tier-price' => 'A larger quantity can\'t cost more per piece than a smaller one.',
                'photo-required' => 'Add at least one photo before submitting. Your changes were saved as a draft.',
            ],
        ],

        'capabilities' => [
            'title' => 'Capabilities',
            'subtitle' => 'Shown to buyers and used to match custom quote requests to you. Update them anytime.',
            'print-methods' => 'Print methods',
            'materials' => 'Materials',
            'max-colors' => 'Max colors',
            'lead-time' => 'Lead time (days)',
            'min-size' => 'Min label size (mm)',
            'max-size' => 'Max label size (mm)',
            'monthly-capacity' => 'Monthly capacity (pcs)',
            'monthly-capacity-hint' => 'How many pieces you can produce in a month.',
            'machines' => 'Machines',
            'machines-hint' => 'One machine per line, e.g. "Muller MÜGRIP 6/66 needle loom".',
            'saved' => 'Capabilities saved.',
        ],
    ],

    'admin' => [
        'portal' => 'Approver Console',

        'menu' => [
            'marketplace' => 'Marketplace',
            'vendors' => 'Vendors',
            'products' => 'Product approvals',
            'orders' => 'Sub-orders',
            'payouts' => 'Payouts',
            'commission' => 'Commission rules',
            'complaints' => 'Complaints',
            'rfqs' => 'Quote requests',
        ],

        'nav' => [
            'queue' => 'Vendor queue',
            'all' => 'All vendors',
            'products' => 'Product queue',
            'orders' => 'Order monitor',
            'complaints' => 'Disputes',
            'rfqs' => 'Quote requests',
            'payouts' => 'Payouts',
            'commission' => 'Commission',
            'back' => 'Back to Admin',
        ],

        'orders' => [
            'title' => 'Order monitor',
            'subtitle' => 'Every vendor sub-order. Watch late and stuck orders and step in when needed.',
            'all-vendors' => 'All vendors',
            'open-order' => 'Open buyer order #:number',
            'refund-due' => 'Refund of :amount is due to the buyer. Issue it from the buyer order in Sales.',
            'cancel' => 'Cancel with refund',
            'cancel-confirm' => 'Cancel this sub-order? Accepted stock goes back to the vendor and a refund is recorded.',
            'mark-delivered' => 'Mark delivered',
            'issue-refund' => 'Issue refund',
            'refund-confirm' => 'Create a refund on the buyer\'s order for this sub-order?',
            'refunded' => ':amount refunded on :date.',
        ],

        'rfqs' => [
            'title' => 'Quote requests',
            'subtitle' => 'Every buyer request, the vendors it went to and their quotes.',
            'invited' => 'Vendors and quotes',
            'passed' => 'Passed',
            'no-reply' => 'No reply yet',
        ],

        'complaints' => [
            'title' => 'Disputes',
            'subtitle' => 'Buyer issues the vendor disputed or did not answer in time. Look at both sides and decide.',
            'vendor-has-time' => 'The vendor still has until :time to respond. You can decide now if needed.',
            'note' => 'Decision note',
            'note-hint' => 'Required. The buyer and the vendor both see it.',
            'refund' => 'Refund the buyer',
            'reprint' => 'Vendor reprints',
            'reject' => 'Close without refund',
            'refund-manual' => 'The buyer hadn\'t paid online, so refund :amount to them directly (e.g. bank transfer), then mark it paid. It has already been deducted from the vendor\'s next payout.',
            'mark-refunded' => 'Mark refund paid',
        ],

        'payouts' => [
            'title' => 'Payouts',
            'subtitle' => 'Review each payout, release it for transfer, then enter the UTR to mark it paid.',
            'run-cycle' => 'Run payout cycle now',
            'run-confirm' => 'Create payouts now for everything eligible?',
            'settings' => 'Settings',
            'next-cycle' => 'Waiting for next cycle',
            'next-cycle-caption' => ':lines line(s) from :vendors vendor(s)',
            'count' => ':count payout(s)',
            'refunds-due' => 'Refunds due to buyers',
            'no-refunds' => 'No refunds pending.',
            'adjustment' => 'Manual adjustment',
            'amount' => 'Amount',
            'amount-hint' => 'Positive to credit the vendor, negative to deduct (e.g. a refund after delivery).',
            'description' => 'Description',
            'add-adjustment' => 'Add to next payout',
            'release' => 'Release payment',
            'mark-paid' => 'Mark as paid',
            'utr-hint' => 'The 12–22 character UTR from the bank transfer.',
            'resume' => 'Take off hold',
            'hold' => 'Put on hold',
            'hold-placeholder' => 'e.g. Bank details changed, open dispute',
            'confirm-hold' => 'Hold payout',
        ],

        'commission' => [
            'title' => 'Commission',
            'subtitle' => 'Default rates come from Settings. Override them per category or per vendor.',
            'precedence' => 'Vendor rate → category rate → default',
            'category-rules' => 'Category rates',
            'no-rules' => 'No category rates. Every category uses the default.',
            'rate' => 'Rate',
            'save-rule' => 'Save rate',
            'vendor-overrides' => 'Vendor rates',
            'no-overrides' => 'No vendor has its own rate.',
            'vendor-rate' => 'Vendor commission (%)',
            'use-default' => 'Category / default rate',
            'days' => ':days days',

            'tiles' => [
                'default-rate' => 'Default commission',
                'tds-rate' => 'TDS',
                'return-window' => 'Return window',
                'cycle' => 'Payout cycle',
            ],
        ],

        'products' => [
            'index' => [
                'title' => 'Products',
                'subtitle' => 'Check photos and specs before products go live.',
                'empty' => 'No products here.',
            ],

            'view' => [
                'approve' => 'Approve & publish',
                'revision' => 'Ask for revision',
                'reject' => 'Reject',
                'note-hint' => 'Required for revision or rejection. The vendor sees it.',
                'note-placeholder' => 'e.g. "Photo shows 35 mm, spec says 40 mm"',
                'not-pending' => 'Only pending products can be decided.',
                'vendor-inactive' => 'The vendor isn\'t active, so the product can\'t go live.',
                'certificate-missing' => 'The vendor has no valid :type certificate. If approved, the product stays hidden until one is verified.',
                'update-of-live' => 'This is a change to a live product. Buyers see the current version until you approve.',
                'open-storefront-product' => 'Open storefront product',
                'decided-approve' => 'Product approved and published.',
                'decided-revision' => 'Revision requested. The vendor has been notified.',
                'decided-reject' => 'Product rejected. The vendor has been notified.',
            ],
        ],

        'vendors' => [
            'index' => [
                'title' => 'Vendors',
                'subtitle' => 'Review applications, documents and bank details.',
                'search' => 'Search company, email or GSTIN',
                'all' => 'All',
                'empty' => 'No vendors here.',
                'vendor' => 'Vendor',
                'owner' => 'Owner',
                'submitted' => 'Submitted',
                'onboarding' => 'Onboarding',
                'kyc' => 'KYC',
                'kyc-summary' => ':verified verified · :pending pending',
                'status' => 'Status',
                'review' => 'Review',
                'showing' => 'Showing :from–:to of :total',
            ],

            'view' => [
                'company' => 'Company',
                'contact' => 'Contact',
                'address' => 'Address',
                'reason' => 'Reason',
                'no-bank' => 'No bank details yet.',
                'no-capabilities' => 'No capabilities yet.',
                'size-range' => 'Size range',
                'penny-drop' => 'Automatic penny-drop verification is not configured. Verify the account manually.',
                'checklist' => 'Onboarding checklist',
                'decision' => 'Decision',
                'note' => 'Note to the vendor',
                'note-hint' => 'Required to reject or ask for changes. The vendor sees it.',
                'last-note' => 'Last note (:date, :name):',
                'approve' => 'Approve',
                'request-changes' => 'Ask for changes',
                'reject-application' => 'Reject application',
                'verify' => 'Verify',
                'reject' => 'Reject',
                'confirm-reject' => 'Reject',
                'reason-placeholder' => 'Reason, e.g. "Image not clear"',
                'reviewed' => 'Review saved and the vendor notified.',
                'not-ready' => 'Verify all required KYC documents and the bank account before approving.',
                'decided-approve' => 'Vendor approved. They can now sell.',
                'decided-reject' => 'Application rejected. The vendor has been notified.',
                'decided-request-changes' => 'Changes requested. The vendor has been notified.',
            ],
        ],
    ],

    'notifications' => [
        'greeting' => 'Hello :name,',
        'reason' => 'Reason: :reason',
        'open-dashboard' => 'Open vendor dashboard',
        'open-vendor' => 'Review vendor',
        'view-order' => 'View your order',
        'view-request' => 'View your request',

        'buyer' => [
            'accepted' => [
                'subject' => 'Order :number accepted by :vendor',
                'line' => ':vendor accepted your order :number and will dispatch it by :date.',
            ],

            'rejected' => [
                'subject' => 'Order :number could not be fulfilled',
                'line' => ':vendor couldn\'t take order :number (:reason). If you paid for it, you will be refunded.',
            ],

            'dispatched' => [
                'subject' => 'Order :number dispatched',
                'line' => ':vendor dispatched order :number with :courier. Tracking number: :awb.',
            ],

            'delivered' => [
                'subject' => 'Order :number delivered',
                'line' => 'Order :number from :vendor was delivered. You can raise an issue within 7 days if anything is wrong.',
            ],

            'cancelled' => [
                'subject' => 'Order :number cancelled',
                'line' => 'Order :number from :vendor was cancelled. If you paid for it, you will be refunded.',
            ],

            'quote-received' => [
                'subject' => 'New quote on :reference',
                'line' => ':vendor sent a quote for your request :reference. Compare quotes and accept the best one.',
            ],

            'quote-updated' => [
                'subject' => 'Updated quote on :reference',
                'line' => ':vendor updated their quote for your request :reference.',
            ],

            'rfq-expired' => [
                'subject' => 'Your request :reference has expired',
                'line' => 'Your quote request :reference closed without an accepted quote. You can send a new request any time.',
            ],

            'complaint-disputed' => [
                'subject' => 'Your issue :reference is with our team',
                'line' => 'The ilabelkart team is now reviewing your issue on order :number and will decide shortly.',
            ],

            'complaint-refund' => [
                'subject' => 'Refund of :amount on :reference',
                'line' => 'Your issue on order :number was resolved with a refund of :amount.',
            ],

            'complaint-reprint' => [
                'subject' => 'Reprint approved on :reference',
                'line' => 'Your issue on order :number was resolved: :vendor will reprint and ship the labels.',
            ],

            'complaint-rejected' => [
                'subject' => 'Update on your issue :reference',
                'line' => 'After reviewing both sides, the ilabelkart team closed your issue on order :number without a refund or reprint.',
            ],

            'reprint-dispatched' => [
                'subject' => 'Reprint for :reference dispatched',
                'line' => 'Your reprint was dispatched with :courier. Tracking number: :awb.',
            ],

            'refunded' => [
                'subject' => 'Refund issued for :number',
                'line' => 'We have refunded :amount for order :number from :vendor.',
            ],

            'cancel-declined' => [
                'subject' => 'Cancellation declined for :number',
                'line' => ':vendor declined your request to cancel :number. The order goes ahead.',
            ],
        ],

        'otp' => [
            'subject' => 'Your ilabelkart verification code',
            'line' => 'Your verification code is :code.',
            'expiry' => 'It expires in :minutes minutes. If you didn\'t request it, ignore this email.',
            'sms' => ':code is your ilabelkart verification code. Valid for :minutes minutes.',
        ],

        'reset-password' => [
            'subject' => 'Reset your ilabelkart vendor password',
            'line' => 'We received a request to reset the password for your vendor account.',
            'action' => 'Reset password',
        ],

        'vendor' => [
            'application-approve' => [
                'subject' => 'Your ilabelkart vendor account is approved',
                'line' => 'Your account is now active. You can add products and start selling.',
            ],

            'application-reject' => [
                'subject' => 'Your ilabelkart vendor application was rejected',
                'line' => 'Your application was rejected. Fix the issues below and resubmit from your onboarding page.',
            ],

            'application-request-changes' => [
                'subject' => 'Changes needed on your ilabelkart application',
                'line' => 'The ilabelkart team needs a few changes before approving your account.',
            ],

            'document-verified' => [
                'subject' => ':type verified',
                'line' => 'Your :type has been verified.',
            ],

            'document-rejected' => [
                'subject' => ':type rejected',
                'line' => 'Your :type was rejected. Please upload it again.',
            ],

            'bank-verified' => [
                'subject' => 'Bank details verified',
                'line' => 'Your bank account has been verified. Payouts will be sent to it.',
            ],

            'bank-rejected' => [
                'subject' => 'Bank details rejected',
                'line' => 'Your bank details were rejected. Please update them.',
            ],

            'certificate-verified' => [
                'subject' => ':type certificate verified',
                'line' => 'Your :type certificate has been verified.',
            ],

            'certificate-rejected' => [
                'subject' => ':type certificate rejected',
                'line' => 'Your :type certificate was rejected. Please upload it again.',
            ],

            'certificate-expiring' => [
                'subject' => ':type certificate expires on :date',
                'line' => 'Your :type certificate expires on :date. Renew it before then to keep your products visible to buyers.',
            ],

            'rfq-invited' => [
                'subject' => 'New quote request :reference',
                'line' => 'A buyer needs :quantity pcs that match your capabilities. Send your price before :date.',
            ],

            'quote-accepted' => [
                'subject' => 'Your quote on :reference was accepted',
                'line' => 'The buyer accepted your quote on :reference. The order will appear in Orders, already accepted, once they check out.',
            ],

            'quote-declined' => [
                'subject' => 'Quote :reference: another vendor was selected',
                'line' => 'The buyer chose another quote for :reference. Thank you for quoting.',
            ],

            'complaint-raised' => [
                'subject' => 'Buyer raised issue :reference',
                'line' => 'The buyer raised issue :reference on order :number. Respond within :hours hours, or it goes to the ilabelkart team.',
            ],

            'complaint-closed' => [
                'subject' => 'Issue :reference closed: :outcome',
                'line' => 'Issue :reference on order :number was closed with: :outcome. Any refund (:amount) is deducted from your next payout.',
            ],

            'payout-paid' => [
                'subject' => 'Payout :reference paid',
                'line' => ':amount has been transferred to your bank account. UTR: :utr.',
            ],

            'payout-on-hold' => [
                'subject' => 'Payout :reference on hold',
                'line' => 'Payout :reference has been put on hold.',
            ],

            'new-order' => [
                'subject' => 'New order :number',
                'line' => 'You have a new order :number. Accept or reject it within :hours hours, or it is rejected automatically.',
            ],

            'auto-rejected' => [
                'subject' => 'Order :number was auto-rejected',
                'line' => 'Order :number wasn\'t accepted in time and was rejected automatically. This lowers your performance score.',
            ],

            'order-cancelled' => [
                'subject' => 'Order :number cancelled',
                'line' => 'Order :number was cancelled. Any stock you had taken for it has been returned.',
            ],

            'cancel-requested' => [
                'subject' => 'Cancellation requested for :number',
                'line' => 'The buyer asked to cancel order :number. Approve or decline it from the order page.',
            ],

            'late-dispatch' => [
                'subject' => 'Late dispatch: :number',
                'line' => 'Order :number has passed its promised dispatch date. Dispatch it as soon as possible.',
            ],

            'product-approve' => [
                'subject' => ':product is live',
                'line' => ':product was approved and buyers can now see it.',
            ],

            'product-revision' => [
                'subject' => 'Changes needed: :product',
                'line' => 'The ilabelkart team needs small changes to :product before it can go live.',
            ],

            'product-reject' => [
                'subject' => ':product was rejected',
                'line' => ':product was rejected. Fix it and click Edit Spec to resubmit.',
            ],

            'low-stock' => [
                'subject' => 'Low stock: :product',
                'line' => ':product is down to :stock pieces. Restock it so buyers can keep ordering.',
            ],

            'certificate-expired' => [
                'subject' => ':type certificate expired',
                'line' => 'Your :type certificate has expired. Products that need it are hidden until you renew it.',
            ],
        ],

        'admin' => [
            'registered' => [
                'subject' => 'New vendor registered: :company',
                'line' => ':company has registered and started onboarding.',
            ],

            'submitted' => [
                'subject' => 'Vendor application to review: :company',
                'line' => ':company submitted their application for approval.',
            ],

            'bank-changed' => [
                'subject' => 'Bank details changed: :company',
                'line' => ':company changed their verified bank details. Payouts are on hold until you verify the new account.',
            ],

            'complaint-raised' => [
                'subject' => 'Complaint raised: :reference',
                'line' => 'A buyer raised :reference against :company on order :number.',
            ],

            'complaint-disputed' => [
                'subject' => 'Dispute to decide: :reference',
                'line' => 'Complaint :reference on order :number from :company needs your decision.',
            ],

            'cancel-requested' => [
                'subject' => 'Cancellation requested: :number',
                'line' => 'A buyer asked :company to cancel order :number.',
            ],

            'late-dispatch' => [
                'subject' => 'Late dispatch: :number',
                'line' => ':company has not dispatched order :number by the promised date.',
            ],

            'product-submitted' => [
                'subject' => 'Product to review: :product',
                'line' => ':company submitted :product for approval.',
            ],

            'certificate-expiring' => [
                'subject' => 'Certificate expiring: :company',
                'line' => 'The :type certificate of :company expires on :date.',
            ],
        ],
    ],
];
