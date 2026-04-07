<?php
require ('../connection.php');
	function get_author_count(){
        global $con;
		$author_count = 0;
		$query = "select count(*) as author_count from authors";
		$query_run = mysqli_query($con,$query);
		while ($row = mysqli_fetch_assoc($query_run)){
			$author_count = $row['author_count'];
		}
		return($author_count);
	}
  
	function get_user_count(){
		global $con;
		$user_count = 0;
		$query = "select count(*) as user_count from users";
		$query_run = mysqli_query($con,$query);
		while ($row = mysqli_fetch_assoc($query_run)){
			$user_count = $row['user_count'];
		}
		return($user_count);
	}

	function get_book_count(){
		global $con;
		$book_count = 0;
		$query = "select count(*) as book_count from books";
		$query_run = mysqli_query($con,$query);
		while ($row = mysqli_fetch_assoc($query_run)){
			$book_count = $row['book_count'];
		}
		return($book_count);
	}

	function get_issue_book_count(){
		global $con;
		$issue_book_count = 0;
		$query = "select count(*) as issue_book_count from issued_books";
		$query_run = mysqli_query($con,$query);
		while ($row = mysqli_fetch_assoc($query_run)){
			$issue_book_count = $row['issue_book_count'];
		}
		return($issue_book_count);
	}

	function get_category_count(){
		global $con;
		$cat_count = 0;
		$query = "select count(*) as cat_count from category";
		$query_run = mysqli_query($con,$query);
		while ($row = mysqli_fetch_assoc($query_run)){
			$cat_count = $row['cat_count'];
		}
		return($cat_count);
	}
?>