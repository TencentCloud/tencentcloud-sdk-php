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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 云原生API网关节点配置。
 *
 * @method string getSpecification() 获取<p>节点配置, 1c2g|2c4g|4c8g|8c16g。</p>
 * @method void setSpecification(string $Specification) 设置<p>节点配置, 1c2g|2c4g|4c8g|8c16g。</p>
 * @method integer getNumber() 获取<p>节点数量，2-9。</p>
 * @method void setNumber(integer $Number) 设置<p>节点数量，2-9。</p>
 */
class CloudNativeAPIGatewayNodeConfig extends AbstractModel
{
    /**
     * @var string <p>节点配置, 1c2g|2c4g|4c8g|8c16g。</p>
     */
    public $Specification;

    /**
     * @var integer <p>节点数量，2-9。</p>
     */
    public $Number;

    /**
     * @param string $Specification <p>节点配置, 1c2g|2c4g|4c8g|8c16g。</p>
     * @param integer $Number <p>节点数量，2-9。</p>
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
        if (array_key_exists("Specification",$param) and $param["Specification"] !== null) {
            $this->Specification = $param["Specification"];
        }

        if (array_key_exists("Number",$param) and $param["Number"] !== null) {
            $this->Number = $param["Number"];
        }
    }
}
