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
 * AI Agent 资产统计项（按主机资产 AgentName 分组）
 *
 * @method string getName() 获取<p>AI Agent 名称</p>
 * @method void setName(string $Name) 设置<p>AI Agent 名称</p>
 * @method integer getCount() 获取<p>该 AgentName 下的主机资产数</p>
 * @method void setCount(integer $Count) 设置<p>该 AgentName 下的主机资产数</p>
 */
class AIAgentStat extends AbstractModel
{
    /**
     * @var string <p>AI Agent 名称</p>
     */
    public $Name;

    /**
     * @var integer <p>该 AgentName 下的主机资产数</p>
     */
    public $Count;

    /**
     * @param string $Name <p>AI Agent 名称</p>
     * @param integer $Count <p>该 AgentName 下的主机资产数</p>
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }
    }
}
