<?php
require_once __DIR__ . '/../config/db.php';

class SeatController {
    
    /**
     * Get all seats
     */
    public static function getAllSeats() {
        $sql = "SELECT s.*, r.room_number FROM Seat s 
                JOIN Room r ON s.room_id = r.room_id 
                ORDER BY s.seat_id";
        return query($sql);
    }
    
    /**
     * Get seats by room
     */
    public static function getSeatsByRoom($room_id) {
        $room_id = (int)$room_id;
        $sql = "SELECT s.* FROM Seat s WHERE s.room_id = $room_id ORDER BY s.seat_number";
        return query($sql);
    }
    
    /**
     * Get seat by ID
     */
    public static function getSeatById($id) {
        $id = (int)$id;
        $sql = "SELECT s.*, r.room_number FROM Seat s 
                JOIN Room r ON s.room_id = r.room_id 
                WHERE s.seat_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Get available seats
     */
    public static function getAvailableSeats() {
        $sql = "SELECT s.*, r.room_number FROM Seat s 
                JOIN Room r ON s.room_id = r.room_id 
                WHERE s.is_available = 1 
                ORDER BY s.seat_id";
        return query($sql);
    }
    
    /**
     * Get available seats count
     */
    public static function getAvailableSeatsCount() {
        $result = query("SELECT COUNT(*) as count FROM Seat WHERE is_available = 1");
        if (!$result) {
            return 0;
        }
        $row = $result->fetch_assoc();
        return $row['count'] ?? 0;
    }
    
    /**
     * Toggle seat availability
     */
    public static function toggleAvailability($seat_id) {
        $seat_id = (int)$seat_id;
        
        $seat = self::getSeatById($seat_id);
        if (!$seat) {
            return array('success' => false, 'message' => 'Seat not found');
        }
        
        $new_status = $seat['is_available'] ? 0 : 1;
        $sql = "UPDATE Seat SET is_available = $new_status WHERE seat_id = $seat_id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Seat availability updated');
        }
        
        return array('success' => false, 'message' => 'Error updating seat');
    }
    
    /**
     * Create seat
     */
    public static function createSeat($data) {
        $seat_number = (int)$data['seat_number'];
        $room_id = (int)$data['room_id'];
        
        $sql = "INSERT INTO Seat (seat_number, is_available, room_id) 
                VALUES ($seat_number, 1, $room_id)";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Seat created successfully');
        }
        
        return array('success' => false, 'message' => 'Error creating seat');
    }
}
?>
