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
 * AI网关消费者模型范围
 *
 * @method string getScopeType() 获取<p>消费者模型生效范围类型</p><p>枚举值：</p><ul><li>INHERIT： 继承所在消费者组的生效模型范围</li><li>ALLOWLIST： 自定义白名单，必须 ⊆ 所在组针对该资源的生效模型集合</li></ul>
 * @method void setScopeType(string $ScopeType) 设置<p>消费者模型生效范围类型</p><p>枚举值：</p><ul><li>INHERIT： 继承所在消费者组的生效模型范围</li><li>ALLOWLIST： 自定义白名单，必须 ⊆ 所在组针对该资源的生效模型集合</li></ul>
 * @method array getAllowList() 获取<p>模型授权白名单列表</p>
 * @method void setAllowList(array $AllowList) 设置<p>模型授权白名单列表</p>
 * @method array getAllowedModels() 获取<p>模型和供应商明细</p>
 * @method void setAllowedModels(array $AllowedModels) 设置<p>模型和供应商明细</p>
 */
class AIGWConsumerModelScope extends AbstractModel
{
    /**
     * @var string <p>消费者模型生效范围类型</p><p>枚举值：</p><ul><li>INHERIT： 继承所在消费者组的生效模型范围</li><li>ALLOWLIST： 自定义白名单，必须 ⊆ 所在组针对该资源的生效模型集合</li></ul>
     */
    public $ScopeType;

    /**
     * @var array <p>模型授权白名单列表</p>
     */
    public $AllowList;

    /**
     * @var array <p>模型和供应商明细</p>
     */
    public $AllowedModels;

    /**
     * @param string $ScopeType <p>消费者模型生效范围类型</p><p>枚举值：</p><ul><li>INHERIT： 继承所在消费者组的生效模型范围</li><li>ALLOWLIST： 自定义白名单，必须 ⊆ 所在组针对该资源的生效模型集合</li></ul>
     * @param array $AllowList <p>模型授权白名单列表</p>
     * @param array $AllowedModels <p>模型和供应商明细</p>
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
        if (array_key_exists("ScopeType",$param) and $param["ScopeType"] !== null) {
            $this->ScopeType = $param["ScopeType"];
        }

        if (array_key_exists("AllowList",$param) and $param["AllowList"] !== null) {
            $this->AllowList = $param["AllowList"];
        }

        if (array_key_exists("AllowedModels",$param) and $param["AllowedModels"] !== null) {
            $this->AllowedModels = [];
            foreach ($param["AllowedModels"] as $key => $value){
                $obj = new AIGWAllowedModel();
                $obj->deserialize($value);
                array_push($this->AllowedModels, $obj);
            }
        }
    }
}
