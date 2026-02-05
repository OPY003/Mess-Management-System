<?php
require_once __DIR__ . '/../config/db.php';

class SeatAssignmentController {
    
    /**
     * Get all seat assignments
     */
    public static function getAllAssignments() {
        $sql = "SELECT sa.*, m.name, s.seat_number, r.room_number FROM Seat_Assignment sa 
                JOIN Member m ON sa.member_id = m.member_id 
                JOIN Seat s ON sa.seat_id = s.seat_id 
                JOIN Room r ON s.room_id = r.room_id 
                ORDER BY sa.start_date DESC";
        return query($sql);
    }
    
    /**
     * Get assignments by member
     */
    public static function getAssignmentsByMember($member_id) {
        $member_id = (int)$member_id;
        $sql = "SELECT sa.*, m.name, s.seat_number, r.room_number FROM Seat_Assignment sa 
                JOIN Member m ON sa.member_id = m.member_id 
                JOIN Seat s ON sa.seat_id = s.seat_id 
                JOIN Room r ON s.room_id = r.room_id 
                WHERE sa.member_id = $member_id 
                ORDER BY sa.start_date DESC";
        return query($sql);
    }
    
    /**
     * Get current assignment for member
     */
    public static function getCurrentAssignmentByMember($member_id) {
        $member_id = (int)$member_id;
        $today = date('Y-m-d');
        $sql = "SELECT sa.*, m.name, s.seat_number, r.room_number FROM Seat_Assignment sa 
                JOIN Member m ON sa.member_id = m.member_id 
                JOIN Seat s ON sa.seat_id = s.seat_id 
                JOIN Room r ON s.room_id = r.room_id 
                WHERE sa.member_id = $member_id AND sa.start_date <= '$today' AND sa.end_date >= '$today' 
                LIMIT 1";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Get assignment by ID
     */
    public static function getAssignmentById($id) {
        $id = (int)$id;
        $sql = "SELECT sa.*, m.name, s.seat_number, r.room_number FROM Seat_Assignment sa 
                JOIN Member m ON sa.member_id = m.member_id 
                JOIN Seat s ON sa.seat_id = s.seat_id 
                JOIN Room r ON s.room_id = r.room_id 
                WHERE sa.assign_id = $id";
        $result = query($sql);
        return $result ? $result->fetch_assoc() : null;
    }
    
    /**
     * Assign seat to member
     */
    public static function assignSeat($data) {
        $start_date = escape($data['start_date']);
        $end_date = escape($data['end_date']);
        $member_id = (int)$data['member_id'];
        $seat_id = (int)$data['seat_id'];
        
        // Check if seat is available
        $seat = query("SELECT is_available FROM Seat WHERE seat_id = $seat_id");
        if (!$seat) {
            return array('success' => false, 'message' => 'Error checking seat availability');
        }
        $seat_row = $seat->fetch_assoc();
        
        if (!$seat_row || !$seat_row['is_available']) {
            return array('success' => false, 'message' => 'Seat is not available');
        }
        
        // Check for conflicting assignments
        $conflict = query("SELECT * FROM Seat_Assignment 
                          WHERE seat_id = $seat_id 
                          AND ((start_date <= '$end_date' AND end_date >= '$start_date'))");
        
        if ($conflict->num_rows > 0) {
            return array('success' => false, 'message' => 'Seat has conflicting assignment');
        }
        
        $sql = "INSERT INTO Seat_Assignment (start_date, end_date, member_id, seat_id) 
                VALUES ('$start_date', '$end_date', $member_id, $seat_id)";
        
        if (query($sql)) {
            // Mark seat as unavailable
            query("UPDATE Seat SET is_available = 0 WHERE seat_id = $seat_id");
            return array('success' => true, 'message' => 'Seat assigned successfully');
        }
        
        return array('success' => false, 'message' => 'Error assigning seat');
    }
    
    /**
     * End seat assignment
     */
    public static function endAssignment($assign_id) {
        $assign_id = (int)$assign_id;
        
        $assignment = self::getAssignmentById($assign_id);
        if (!$assignment) {
            return array('success' => false, 'message' => 'Assignment not found');
        }
        
        $today = date('Y-m-d');
        $sql = "UPDATE Seat_Assignment SET end_date = '$today' WHERE assign_id = $assign_id";
        
        if (query($sql)) {
            // Mark seat as available
            query("UPDATE Seat SET is_available = 1 WHERE seat_id = " . $assignment['seat_id']);
            return array('success' => true, 'message' => 'Assignment ended successfully');
        }
        
        return array('success' => false, 'message' => 'Error ending assignment');
    }
}
?>
