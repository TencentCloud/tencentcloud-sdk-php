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
 * 集团成员日志接入的一条过滤条件
 *
 * @method string getName() 获取<p>过滤字段。多个过滤条件之间为 AND。Common 在 Uin、NickName、MemberId 之间为 OR</p>
枚举值：
Common：同时搜索 Uin、NickName、MemberId
Uin：主账号 UIN
NickName：账号昵称
MemberId：成员 ID
AppId：AppId
NodeName：部门名称
 * @method void setName(string $Name) 设置<p>过滤字段。多个过滤条件之间为 AND。Common 在 Uin、NickName、MemberId 之间为 OR</p>
枚举值：
Common：同时搜索 Uin、NickName、MemberId
Uin：主账号 UIN
NickName：账号昵称
MemberId：成员 ID
AppId：AppId
NodeName：部门名称
 * @method array getValues() 获取<p>过滤值</p>
 * @method void setValues(array $Values) 设置<p>过滤值</p>
 * @method integer getOperatorType() 获取<p>比较方式</p>
枚举值：
1：等于
6：不等于
7：在列表中
8：不在列表中
9：模糊匹配
13：非模糊匹配
 * @method void setOperatorType(integer $OperatorType) 设置<p>比较方式</p>
枚举值：
1：等于
6：不等于
7：在列表中
8：不在列表中
9：模糊匹配
13：非模糊匹配
 */
class OrganizationLogAccessFilterItem extends AbstractModel
{
    /**
     * @var string <p>过滤字段。多个过滤条件之间为 AND。Common 在 Uin、NickName、MemberId 之间为 OR</p>
枚举值：
Common：同时搜索 Uin、NickName、MemberId
Uin：主账号 UIN
NickName：账号昵称
MemberId：成员 ID
AppId：AppId
NodeName：部门名称
     */
    public $Name;

    /**
     * @var array <p>过滤值</p>
     */
    public $Values;

    /**
     * @var integer <p>比较方式</p>
枚举值：
1：等于
6：不等于
7：在列表中
8：不在列表中
9：模糊匹配
13：非模糊匹配
     */
    public $OperatorType;

    /**
     * @param string $Name <p>过滤字段。多个过滤条件之间为 AND。Common 在 Uin、NickName、MemberId 之间为 OR</p>
枚举值：
Common：同时搜索 Uin、NickName、MemberId
Uin：主账号 UIN
NickName：账号昵称
MemberId：成员 ID
AppId：AppId
NodeName：部门名称
     * @param array $Values <p>过滤值</p>
     * @param integer $OperatorType <p>比较方式</p>
枚举值：
1：等于
6：不等于
7：在列表中
8：不在列表中
9：模糊匹配
13：非模糊匹配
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

        if (array_key_exists("Values",$param) and $param["Values"] !== null) {
            $this->Values = $param["Values"];
        }

        if (array_key_exists("OperatorType",$param) and $param["OperatorType"] !== null) {
            $this->OperatorType = $param["OperatorType"];
        }
    }
}
