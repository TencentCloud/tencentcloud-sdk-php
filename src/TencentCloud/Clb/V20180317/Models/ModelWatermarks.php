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
namespace TencentCloud\Clb\V20180317\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CMR实例对于其绑定生文模型的各优先级分流水位配置。

该配置生效需同时满足：1、实例级别QoS功能开关打开；2、生文BYOK模型的RPM/TPM容量配置不为空。
BYOK模型容量紧缺状态下，某优先级的请求到达网关后，将根据生文BYOK模型的RPM/TPM容量配置与当前该模型的RPM/TPM统计值计算该生文BYOK模型的利用率。若利用率到达该优先级的水位配置，则将该请求分流至用户配置的Fallback链路上的其他模型，保障更高优先级的请求QoS。
 *
 * @method string getModelName() 获取<p>BYOK模型的对外名称</p><p>BYOK模型的对外名称也即用户请求访问的模型名称。仅支持生文模型。</p>
 * @method void setModelName(string $ModelName) 设置<p>BYOK模型的对外名称</p><p>BYOK模型的对外名称也即用户请求访问的模型名称。仅支持生文模型。</p>
 * @method array getWatermarks() 获取<p>指定名称的BYOK模型的各优先级水位配置</p><p>需满足0 &lt; W(2) ≤ W(1) ≤ W(0) ≤ 100，即更高优先级的水位配置必须大于等于低一级优先级的水位配置。</p>
 * @method void setWatermarks(array $Watermarks) 设置<p>指定名称的BYOK模型的各优先级水位配置</p><p>需满足0 &lt; W(2) ≤ W(1) ≤ W(0) ≤ 100，即更高优先级的水位配置必须大于等于低一级优先级的水位配置。</p>
 */
class ModelWatermarks extends AbstractModel
{
    /**
     * @var string <p>BYOK模型的对外名称</p><p>BYOK模型的对外名称也即用户请求访问的模型名称。仅支持生文模型。</p>
     */
    public $ModelName;

    /**
     * @var array <p>指定名称的BYOK模型的各优先级水位配置</p><p>需满足0 &lt; W(2) ≤ W(1) ≤ W(0) ≤ 100，即更高优先级的水位配置必须大于等于低一级优先级的水位配置。</p>
     */
    public $Watermarks;

    /**
     * @param string $ModelName <p>BYOK模型的对外名称</p><p>BYOK模型的对外名称也即用户请求访问的模型名称。仅支持生文模型。</p>
     * @param array $Watermarks <p>指定名称的BYOK模型的各优先级水位配置</p><p>需满足0 &lt; W(2) ≤ W(1) ≤ W(0) ≤ 100，即更高优先级的水位配置必须大于等于低一级优先级的水位配置。</p>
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
        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Watermarks",$param) and $param["Watermarks"] !== null) {
            $this->Watermarks = [];
            foreach ($param["Watermarks"] as $key => $value){
                $obj = new Watermarks();
                $obj->deserialize($value);
                array_push($this->Watermarks, $obj);
            }
        }
    }
}
