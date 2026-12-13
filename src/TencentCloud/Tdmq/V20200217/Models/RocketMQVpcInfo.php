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
namespace TencentCloud\Tdmq\V20200217\Models;
use TencentCloud\Common\AbstractModel;

/**
 * VPC 信息
 *
 * @method string getVpcId() 获取<p>vpc信息</p>
 * @method void setVpcId(string $VpcId) 设置<p>vpc信息</p>
 * @method string getSubnetId() 获取<p>子网信息</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网信息</p>
 * @method string getVpcName() 获取<p>VPC 名称</p>
 * @method void setVpcName(string $VpcName) 设置<p>VPC 名称</p>
 */
class RocketMQVpcInfo extends AbstractModel
{
    /**
     * @var string <p>vpc信息</p>
     */
    public $VpcId;

    /**
     * @var string <p>子网信息</p>
     */
    public $SubnetId;

    /**
     * @var string <p>VPC 名称</p>
     */
    public $VpcName;

    /**
     * @param string $VpcId <p>vpc信息</p>
     * @param string $SubnetId <p>子网信息</p>
     * @param string $VpcName <p>VPC 名称</p>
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
        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VpcName",$param) and $param["VpcName"] !== null) {
            $this->VpcName = $param["VpcName"];
        }
    }
}
