<?php
require_once __DIR__ . '/../config/db.php';

class RoomController {
    
    /**
     * Get all rooms
     */
    public static function getAllRooms() {
        $sql = "SELECT * FROM Room ORDER BY room_id";
        return query($sql);
    }
    
    /**
     * Get room by ID
     */
    public static function getRoomById($id) {
        $id = (int)$id;
        $sql = "SELECT * FROM Room WHERE room_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Create room
     */
    public static function createRoom($data) {
        $room_number = escape($data['room_number']);
        $total_seats = (int)$data['total_seats'];
        
        $sql = "INSERT INTO Room (room_number, total_seats) 
                VALUES ('$room_number', $total_seats)";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Room created successfully');
        }
        
        return array('success' => false, 'message' => 'Error creating room');
    }
    
    /**
     * Update room
     */
    public static function updateRoom($id, $data) {
        $id = (int)$id;
        $room_number = escape($data['room_number']);
        $total_seats = (int)$data['total_seats'];
        
        $sql = "UPDATE Room SET room_number = '$room_number', total_seats = $total_seats 
                WHERE room_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Room updated successfully');
        }
        
        return array('success' => false, 'message' => 'Error updating room');
    }
    
    /**
     * Delete room
     */
    public static function deleteRoom($id) {
        $id = (int)$id;
        
        // Delete seats first
        query("DELETE FROM Seat WHERE room_id = $id");
        
        $sql = "DELETE FROM Room WHERE room_id = $id";
        
        if (query($sql)) {
            return array('success' => true, 'message' => 'Room deleted successfully');
        }
        
        return array('success' => false, 'message' => 'Error deleting room');
    }
}
?>
