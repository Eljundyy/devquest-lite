@extends('layouts.error')

@section('code', '403')
@section('title', 'Access denied')
@section('messege', $exception->getMessage() ?: 'You do not have permission to access this page.')