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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 版本管理配置组工作模式信息。
 *
 * @method string getConfigGroupType() 获取<p>配置组类型。</p><p>枚举值：</p><ul><li>l7_acceleration： 七层加速配置组</li><li>edge_functions： 原边缘函数触发规则配置组，已废弃，请使用 edge_function_triggers。</li><li>web_security： Web 防护配置组</li><li>edge_function_lists： 边缘函数代码配置组</li><li>edge_function_triggers： 边缘函数触发规则配置组</li></ul>
 * @method void setConfigGroupType(string $ConfigGroupType) 设置<p>配置组类型。</p><p>枚举值：</p><ul><li>l7_acceleration： 七层加速配置组</li><li>edge_functions： 原边缘函数触发规则配置组，已废弃，请使用 edge_function_triggers。</li><li>web_security： Web 防护配置组</li><li>edge_function_lists： 边缘函数代码配置组</li><li>edge_function_triggers： 边缘函数触发规则配置组</li></ul>
 * @method string getWorkMode() 获取<p>工作模式，可选项如下：<li>immediate_effect: 即时生效模式；</li><li>version_control: 版本管理模式。</li></p>
 * @method void setWorkMode(string $WorkMode) 设置<p>工作模式，可选项如下：<li>immediate_effect: 即时生效模式；</li><li>version_control: 版本管理模式。</li></p>
 */
class ConfigGroupWorkModeInfo extends AbstractModel
{
    /**
     * @var string <p>配置组类型。</p><p>枚举值：</p><ul><li>l7_acceleration： 七层加速配置组</li><li>edge_functions： 原边缘函数触发规则配置组，已废弃，请使用 edge_function_triggers。</li><li>web_security： Web 防护配置组</li><li>edge_function_lists： 边缘函数代码配置组</li><li>edge_function_triggers： 边缘函数触发规则配置组</li></ul>
     */
    public $ConfigGroupType;

    /**
     * @var string <p>工作模式，可选项如下：<li>immediate_effect: 即时生效模式；</li><li>version_control: 版本管理模式。</li></p>
     */
    public $WorkMode;

    /**
     * @param string $ConfigGroupType <p>配置组类型。</p><p>枚举值：</p><ul><li>l7_acceleration： 七层加速配置组</li><li>edge_functions： 原边缘函数触发规则配置组，已废弃，请使用 edge_function_triggers。</li><li>web_security： Web 防护配置组</li><li>edge_function_lists： 边缘函数代码配置组</li><li>edge_function_triggers： 边缘函数触发规则配置组</li></ul>
     * @param string $WorkMode <p>工作模式，可选项如下：<li>immediate_effect: 即时生效模式；</li><li>version_control: 版本管理模式。</li></p>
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
        if (array_key_exists("ConfigGroupType",$param) and $param["ConfigGroupType"] !== null) {
            $this->ConfigGroupType = $param["ConfigGroupType"];
        }

        if (array_key_exists("WorkMode",$param) and $param["WorkMode"] !== null) {
            $this->WorkMode = $param["WorkMode"];
        }
    }
}
