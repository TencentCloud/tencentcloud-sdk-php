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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * HTTPServiceSecuritySet 安全防控配置（域名维度）。仅支持自定义域名。
BASIC 支持 Referer、客户端 IP、UA 防护；PRECISE 支持 URL 路径、完整 URI、请求方法、Host、客户端 IP、Referer、UA 及自定义请求头条件。
规则优先级说明：仅 PRECISE 支持 Priority，数值越小优先级越高，未设置按 0 处理；同优先级按 OBSERVE → ALLOW → DENY 顺序评估。OBSERVE 命中后继续评估，ALLOW/DENY 命中后终止。
 *
 * @method array getRules() 获取<p>安全规则列表</p><p>入参限制：基础防护默认最多 100 条，精确匹配最多 5 条；精确匹配实际可用数量受环境套餐限制</p>
 * @method void setRules(array $Rules) 设置<p>安全规则列表</p><p>入参限制：基础防护默认最多 100 条，精确匹配最多 5 条；精确匹配实际可用数量受环境套餐限制</p>
 */
class HTTPServiceSecuritySet extends AbstractModel
{
    /**
     * @var array <p>安全规则列表</p><p>入参限制：基础防护默认最多 100 条，精确匹配最多 5 条；精确匹配实际可用数量受环境套餐限制</p>
     */
    public $Rules;

    /**
     * @param array $Rules <p>安全规则列表</p><p>入参限制：基础防护默认最多 100 条，精确匹配最多 5 条；精确匹配实际可用数量受环境套餐限制</p>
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
        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new HTTPServiceSecurityRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }
    }
}
