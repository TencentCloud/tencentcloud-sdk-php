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
 * AI网关意图二级路由配置
 *
 * @method array getSelectedTypes() 获取<p>二级路由的策略</p>
 * @method void setSelectedTypes(array $SelectedTypes) 设置<p>二级路由的策略</p>
 * @method array getWeightedConfig() 获取<p>权重路由配置</p>
 * @method void setWeightedConfig(array $WeightedConfig) 设置<p>权重路由配置</p>
 * @method AIGWLatencyPriorityConfig getLatencyPriorityConfig() 获取<p>延迟路由配置</p>
 * @method void setLatencyPriorityConfig(AIGWLatencyPriorityConfig $LatencyPriorityConfig) 设置<p>延迟路由配置</p>
 */
class AIGWIntentRouteTarget extends AbstractModel
{
    /**
     * @var array <p>二级路由的策略</p>
     */
    public $SelectedTypes;

    /**
     * @var array <p>权重路由配置</p>
     */
    public $WeightedConfig;

    /**
     * @var AIGWLatencyPriorityConfig <p>延迟路由配置</p>
     */
    public $LatencyPriorityConfig;

    /**
     * @param array $SelectedTypes <p>二级路由的策略</p>
     * @param array $WeightedConfig <p>权重路由配置</p>
     * @param AIGWLatencyPriorityConfig $LatencyPriorityConfig <p>延迟路由配置</p>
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
        if (array_key_exists("SelectedTypes",$param) and $param["SelectedTypes"] !== null) {
            $this->SelectedTypes = $param["SelectedTypes"];
        }

        if (array_key_exists("WeightedConfig",$param) and $param["WeightedConfig"] !== null) {
            $this->WeightedConfig = [];
            foreach ($param["WeightedConfig"] as $key => $value){
                $obj = new CloudNativeAPIGatewayLLMModelServiceRouteWeightedStrategy();
                $obj->deserialize($value);
                array_push($this->WeightedConfig, $obj);
            }
        }

        if (array_key_exists("LatencyPriorityConfig",$param) and $param["LatencyPriorityConfig"] !== null) {
            $this->LatencyPriorityConfig = new AIGWLatencyPriorityConfig();
            $this->LatencyPriorityConfig->deserialize($param["LatencyPriorityConfig"]);
        }
    }
}
