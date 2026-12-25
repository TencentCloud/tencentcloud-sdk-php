<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 集群机房信息
 *
 * @method string getClusterId() 获取<p>集群id</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群id</p>
 * @method string getRoomId() 获取<p>机房id</p>
 * @method void setRoomId(string $RoomId) 设置<p>机房id</p>
 * @method string getQueueId() 获取<p>队列id</p>
 * @method void setQueueId(string $QueueId) 设置<p>队列id</p>
 * @method string getSupplier() 获取<p>供给说明</p>
 * @method void setSupplier(string $Supplier) 设置<p>供给说明</p>
 */
class ClusterRoomInfo extends AbstractModel
{
    /**
     * @var string <p>集群id</p>
     */
    public $ClusterId;

    /**
     * @var string <p>机房id</p>
     */
    public $RoomId;

    /**
     * @var string <p>队列id</p>
     */
    public $QueueId;

    /**
     * @var string <p>供给说明</p>
     */
    public $Supplier;

    /**
     * @param string $ClusterId <p>集群id</p>
     * @param string $RoomId <p>机房id</p>
     * @param string $QueueId <p>队列id</p>
     * @param string $Supplier <p>供给说明</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("RoomId",$param) and $param["RoomId"] !== null) {
            $this->RoomId = $param["RoomId"];
        }

        if (array_key_exists("QueueId",$param) and $param["QueueId"] !== null) {
            $this->QueueId = $param["QueueId"];
        }

        if (array_key_exists("Supplier",$param) and $param["Supplier"] !== null) {
            $this->Supplier = $param["Supplier"];
        }
    }
}
