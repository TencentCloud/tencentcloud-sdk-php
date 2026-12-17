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
namespace TencentCloud\Waf\V20180125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 拦截页面或响应页面的引用规则
 *
 * @method string getDomain() 获取域名
 * @method void setDomain(string $Domain) 设置域名
 * @method string getType() 获取规则属于哪个模块，可选值为：domain、bot、api_limit、applet、acl、cc
 * @method void setType(string $Type) 设置规则属于哪个模块，可选值为：domain、bot、api_limit、applet、acl、cc
 * @method string getRuleID() 获取规则ID，为空表示应用在整个域名
 * @method void setRuleID(string $RuleID) 设置规则ID，为空表示应用在整个域名
 * @method string getSceneID() 获取场景ID，如果是bot自定义规则，则返回场景ID用于跳转查询
 * @method void setSceneID(string $SceneID) 设置场景ID，如果是bot自定义规则，则返回场景ID用于跳转查询
 */
class CustomPageRuleItem extends AbstractModel
{
    /**
     * @var string 域名
     */
    public $Domain;

    /**
     * @var string 规则属于哪个模块，可选值为：domain、bot、api_limit、applet、acl、cc
     */
    public $Type;

    /**
     * @var string 规则ID，为空表示应用在整个域名
     */
    public $RuleID;

    /**
     * @var string 场景ID，如果是bot自定义规则，则返回场景ID用于跳转查询
     */
    public $SceneID;

    /**
     * @param string $Domain 域名
     * @param string $Type 规则属于哪个模块，可选值为：domain、bot、api_limit、applet、acl、cc
     * @param string $RuleID 规则ID，为空表示应用在整个域名
     * @param string $SceneID 场景ID，如果是bot自定义规则，则返回场景ID用于跳转查询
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
        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("RuleID",$param) and $param["RuleID"] !== null) {
            $this->RuleID = $param["RuleID"];
        }

        if (array_key_exists("SceneID",$param) and $param["SceneID"] !== null) {
            $this->SceneID = $param["SceneID"];
        }
    }
}
