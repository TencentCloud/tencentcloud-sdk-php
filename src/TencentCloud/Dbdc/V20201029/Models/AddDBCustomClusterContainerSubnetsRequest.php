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
namespace TencentCloud\Dbdc\V20201029\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AddDBCustomClusterContainerSubnets请求参数结构体
 *
 * @method string getClusterId() 获取<p>集群ID</p><p>参数格式：dbcc-vduu0jih</p>
 * @method void setClusterId(string $ClusterId) 设置<p>集群ID</p><p>参数格式：dbcc-vduu0jih</p>
 * @method array getSubnetIds() 获取<p>集群容器子网</p><p>参数格式：subnet-clk8il4i</p>
 * @method void setSubnetIds(array $SubnetIds) 设置<p>集群容器子网</p><p>参数格式：subnet-clk8il4i</p>
 */
class AddDBCustomClusterContainerSubnetsRequest extends AbstractModel
{
    /**
     * @var string <p>集群ID</p><p>参数格式：dbcc-vduu0jih</p>
     */
    public $ClusterId;

    /**
     * @var array <p>集群容器子网</p><p>参数格式：subnet-clk8il4i</p>
     */
    public $SubnetIds;

    /**
     * @param string $ClusterId <p>集群ID</p><p>参数格式：dbcc-vduu0jih</p>
     * @param array $SubnetIds <p>集群容器子网</p><p>参数格式：subnet-clk8il4i</p>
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

        if (array_key_exists("SubnetIds",$param) and $param["SubnetIds"] !== null) {
            $this->SubnetIds = $param["SubnetIds"];
        }
    }
}
