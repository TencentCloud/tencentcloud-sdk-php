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
 * ModifyFileTamperRule请求参数结构体
 *
 * @method string getName() 获取<p>规则名称</p>
 * @method void setName(string $Name) 设置<p>规则名称</p>
 * @method array getRules() 获取<p>规则内容</p>
 * @method void setRules(array $Rules) 设置<p>规则内容</p>
 * @method integer getIsGlobal() 获取<p>是否全局规则(默认否) 0：否 ，1：是，全局是Uuids 可为空</p>
 * @method void setIsGlobal(integer $IsGlobal) 设置<p>是否全局规则(默认否) 0：否 ，1：是，全局是Uuids 可为空</p>
 * @method integer getStatus() 获取<p>启用状态 0: 启用 1: 已关闭</p>
 * @method void setStatus(integer $Status) 设置<p>启用状态 0: 启用 1: 已关闭</p>
 * @method integer getId() 获取<p>规则id  不填或者0表示新增</p>
 * @method void setId(integer $Id) 设置<p>规则id  不填或者0表示新增</p>
 * @method array getUuids() 获取<p>影响的主机uuid集合</p>
 * @method void setUuids(array $Uuids) 设置<p>影响的主机uuid集合</p>
 * @method integer getLevel() 获取<p>风险等级 0：无， 1: 高危， 2:中危， 3: 低危</p>
 * @method void setLevel(integer $Level) 设置<p>风险等级 0：无， 1: 高危， 2:中危， 3: 低危</p>
 * @method string getAddWhiteType() 获取<p>加白处理类型</p><li>cur 仅对当前加白</li><li>all 所有符合条件加白</li>
 * @method void setAddWhiteType(string $AddWhiteType) 设置<p>加白处理类型</p><li>cur 仅对当前加白</li><li>all 所有符合条件加白</li>
 */
class ModifyFileTamperRuleRequest extends AbstractModel
{
    /**
     * @var string <p>规则名称</p>
     */
    public $Name;

    /**
     * @var array <p>规则内容</p>
     */
    public $Rules;

    /**
     * @var integer <p>是否全局规则(默认否) 0：否 ，1：是，全局是Uuids 可为空</p>
     */
    public $IsGlobal;

    /**
     * @var integer <p>启用状态 0: 启用 1: 已关闭</p>
     */
    public $Status;

    /**
     * @var integer <p>规则id  不填或者0表示新增</p>
     */
    public $Id;

    /**
     * @var array <p>影响的主机uuid集合</p>
     */
    public $Uuids;

    /**
     * @var integer <p>风险等级 0：无， 1: 高危， 2:中危， 3: 低危</p>
     */
    public $Level;

    /**
     * @var string <p>加白处理类型</p><li>cur 仅对当前加白</li><li>all 所有符合条件加白</li>
     */
    public $AddWhiteType;

    /**
     * @param string $Name <p>规则名称</p>
     * @param array $Rules <p>规则内容</p>
     * @param integer $IsGlobal <p>是否全局规则(默认否) 0：否 ，1：是，全局是Uuids 可为空</p>
     * @param integer $Status <p>启用状态 0: 启用 1: 已关闭</p>
     * @param integer $Id <p>规则id  不填或者0表示新增</p>
     * @param array $Uuids <p>影响的主机uuid集合</p>
     * @param integer $Level <p>风险等级 0：无， 1: 高危， 2:中危， 3: 低危</p>
     * @param string $AddWhiteType <p>加白处理类型</p><li>cur 仅对当前加白</li><li>all 所有符合条件加白</li>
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

        if (array_key_exists("Rules",$param) and $param["Rules"] !== null) {
            $this->Rules = [];
            foreach ($param["Rules"] as $key => $value){
                $obj = new FileTamperRule();
                $obj->deserialize($value);
                array_push($this->Rules, $obj);
            }
        }

        if (array_key_exists("IsGlobal",$param) and $param["IsGlobal"] !== null) {
            $this->IsGlobal = $param["IsGlobal"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Uuids",$param) and $param["Uuids"] !== null) {
            $this->Uuids = $param["Uuids"];
        }

        if (array_key_exists("Level",$param) and $param["Level"] !== null) {
            $this->Level = $param["Level"];
        }

        if (array_key_exists("AddWhiteType",$param) and $param["AddWhiteType"] !== null) {
            $this->AddWhiteType = $param["AddWhiteType"];
        }
    }
}
