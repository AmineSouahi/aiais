<style>/* Add this CSS to your existing stylesheet or create a new one */

    .volunteer-details {
        max-width: 600px;
        margin: 0 auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: #f9f9f9;
    }
    
    .volunteer-details h1 {
        margin-top: 0;
    }
    
    .details p {
        margin-bottom: 10px;
    }
    
    .btn-secondary {
        display: inline-block;
        padding: 8px 16px;
        background-color: #008800;
        color: #fff;
        text-decoration: none;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
    
    .btn-secondary:hover {
        background-color: #006600;
    }
</style>    
<div class="volunteer-details">
    <h1>Volunteer Details</h1>
    <div class="details">
        <p><strong>Name:</strong> {{ $volunteer->full_name }}</p>
        <p><strong>Email:</strong> {{ $volunteer->email }}</p>
        <p><strong>Description:</strong> {{ $volunteer->description }}</p>
    </div>
    <a href="{{ route('volunteers.index') }}" class="btn btn-secondary">Back</a>
</div>