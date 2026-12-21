<?php

namespace App\Enums;

enum ShipmentStatus: string
{
    case PendingReview = 'pending_review';
    case Accepted = 'accepted';
    case ReceivedAtOrigin = 'received_at_origin';
    case Sorting = 'sorting';
    case ReadyForDispatch = 'ready_for_dispatch';
    case InTransit = 'in_transit';
    case ArrivedAtDestination = 'arrived_at_destination';
    case ReadyForDelivery = 'ready_for_delivery';
    case OutForDelivery = 'out_for_delivery';
    case Delivered = 'delivered';
    case DeliveryFailed = 'delivery_failed';
    case ReturnedToSender = 'returned_to_sender';
    case Exception = 'exception';
}
