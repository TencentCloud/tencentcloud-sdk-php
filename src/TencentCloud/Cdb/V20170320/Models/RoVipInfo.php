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
namespace TencentCloud\Cdb\V20170320\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 只读vip信息
 *
 * @method integer getRoVipStatus() 获取<p>只读vip状态</p>
 * @method void setRoVipStatus(integer $RoVipStatus) 设置<p>只读vip状态</p>
 * @method integer getRoSubnetId() 获取<p>只读vip的子网</p>
 * @method void setRoSubnetId(integer $RoSubnetId) 设置<p>只读vip的子网</p>
 * @method integer getRoVpcId() 获取<p>只读vip的私有网络</p>
 * @method void setRoVpcId(integer $RoVpcId) 设置<p>只读vip的私有网络</p>
 * @method integer getRoVport() 获取<p>只读vip的端口号</p>
 * @method void setRoVport(integer $RoVport) 设置<p>只读vip的端口号</p>
 * @method string getRoVip() 获取<p>只读vip</p>
 * @method void setRoVip(string $RoVip) 设置<p>只读vip</p>
 */
class RoVipInfo extends AbstractModel
{
    /**
     * @var integer <p>只读vip状态</p>
     */
    public $RoVipStatus;

    /**
     * @var integer <p>只读vip的子网</p>
     */
    public $RoSubnetId;

    /**
     * @var integer <p>只读vip的私有网络</p>
     */
    public $RoVpcId;

    /**
     * @var integer <p>只读vip的端口号</p>
     */
    public $RoVport;

    /**
     * @var string <p>只读vip</p>
     */
    public $RoVip;

    /**
     * @param integer $RoVipStatus <p>只读vip状态</p>
     * @param integer $RoSubnetId <p>只读vip的子网</p>
     * @param integer $RoVpcId <p>只读vip的私有网络</p>
     * @param integer $RoVport <p>只读vip的端口号</p>
     * @param string $RoVip <p>只读vip</p>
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
        if (array_key_exists("RoVipStatus",$param) and $param["RoVipStatus"] !== null) {
            $this->RoVipStatus = $param["RoVipStatus"];
        }

        if (array_key_exists("RoSubnetId",$param) and $param["RoSubnetId"] !== null) {
            $this->RoSubnetId = $param["RoSubnetId"];
        }

        if (array_key_exists("RoVpcId",$param) and $param["RoVpcId"] !== null) {
            $this->RoVpcId = $param["RoVpcId"];
        }

        if (array_key_exists("RoVport",$param) and $param["RoVport"] !== null) {
            $this->RoVport = $param["RoVport"];
        }

        if (array_key_exists("RoVip",$param) and $param["RoVip"] !== null) {
            $this->RoVip = $param["RoVip"];
        }
    }
}
