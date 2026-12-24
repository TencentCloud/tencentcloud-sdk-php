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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CKafka 实例信息
 *
 * @method string getInstance() 获取CKafka 实例 ID
 * @method void setInstance(string $Instance) 设置CKafka 实例 ID
 * @method string getInstanceName() 获取CKafka 实例名称
 * @method void setInstanceName(string $InstanceName) 设置CKafka 实例名称
 * @method string getRegionId() 获取CKafka 实例所在地域 ID，例如 ap-guangzhou
 * @method void setRegionId(string $RegionId) 设置CKafka 实例所在地域 ID，例如 ap-guangzhou
 */
class KafkaInstanceItem extends AbstractModel
{
    /**
     * @var string CKafka 实例 ID
     */
    public $Instance;

    /**
     * @var string CKafka 实例名称
     */
    public $InstanceName;

    /**
     * @var string CKafka 实例所在地域 ID，例如 ap-guangzhou
     */
    public $RegionId;

    /**
     * @param string $Instance CKafka 实例 ID
     * @param string $InstanceName CKafka 实例名称
     * @param string $RegionId CKafka 实例所在地域 ID，例如 ap-guangzhou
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
        if (array_key_exists("Instance",$param) and $param["Instance"] !== null) {
            $this->Instance = $param["Instance"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }

        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }
    }
}
