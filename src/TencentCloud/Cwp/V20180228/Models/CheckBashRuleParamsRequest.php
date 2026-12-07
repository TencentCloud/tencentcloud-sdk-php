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
namespace TencentCloud\Cwp\V20180228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CheckBashRuleParams请求参数结构体
 *
 * @method string getCheckField() 获取<p>校验内容 Name或Rule ，两个都要校验时逗号分割</p>
 * @method void setCheckField(string $CheckField) 设置<p>校验内容 Name或Rule ，两个都要校验时逗号分割</p>
 * @method integer getEventId() 获取<p>在事件列表中新增白名时需要提交事件ID</p>
 * @method void setEventId(integer $EventId) 设置<p>在事件列表中新增白名时需要提交事件ID</p>
 * @method string getName() 获取<p>填入的规则名称</p>
 * @method void setName(string $Name) 设置<p>填入的规则名称</p>
 * @method string getRule() 获取<p>用户填入的正则表达式：&quot;正则表达式&quot; 需与 &quot;提交EventId对应的命令内容&quot; 相匹配</p>
 * @method void setRule(string $Rule) 设置<p>用户填入的正则表达式：&quot;正则表达式&quot; 需与 &quot;提交EventId对应的命令内容&quot; 相匹配</p>
 * @method integer getId() 获取<p>编辑时传的规则id</p>
 * @method void setId(integer $Id) 设置<p>编辑时传的规则id</p>
 */
class CheckBashRuleParamsRequest extends AbstractModel
{
    /**
     * @var string <p>校验内容 Name或Rule ，两个都要校验时逗号分割</p>
     */
    public $CheckField;

    /**
     * @var integer <p>在事件列表中新增白名时需要提交事件ID</p>
     */
    public $EventId;

    /**
     * @var string <p>填入的规则名称</p>
     */
    public $Name;

    /**
     * @var string <p>用户填入的正则表达式：&quot;正则表达式&quot; 需与 &quot;提交EventId对应的命令内容&quot; 相匹配</p>
     */
    public $Rule;

    /**
     * @var integer <p>编辑时传的规则id</p>
     */
    public $Id;

    /**
     * @param string $CheckField <p>校验内容 Name或Rule ，两个都要校验时逗号分割</p>
     * @param integer $EventId <p>在事件列表中新增白名时需要提交事件ID</p>
     * @param string $Name <p>填入的规则名称</p>
     * @param string $Rule <p>用户填入的正则表达式：&quot;正则表达式&quot; 需与 &quot;提交EventId对应的命令内容&quot; 相匹配</p>
     * @param integer $Id <p>编辑时传的规则id</p>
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
        if (array_key_exists("CheckField",$param) and $param["CheckField"] !== null) {
            $this->CheckField = $param["CheckField"];
        }

        if (array_key_exists("EventId",$param) and $param["EventId"] !== null) {
            $this->EventId = $param["EventId"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Rule",$param) and $param["Rule"] !== null) {
            $this->Rule = $param["Rule"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }
    }
}
