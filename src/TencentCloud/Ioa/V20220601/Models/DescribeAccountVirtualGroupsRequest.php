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
namespace TencentCloud\Ioa\V20220601\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAccountVirtualGroups请求参数结构体
 *
 * @method string getDomainInstanceId() 获取<p>管理域ID，用于表示管理员当前所处的管辖范围。若企业未进行管理域的划分，可直接传入根域&quot;1&quot;，此时表示针对当前企业的全部设备和账号进行接口CRUD。若企业配置了管理域划分，可结合当前管理员有权限管辖的域，传入对应的域 ID，域 ID 对应数值在页面「系统通用设置」-「管理员及权限」-「管理域列表」-“域ID”列</p>
 * @method void setDomainInstanceId(string $DomainInstanceId) 设置<p>管理域ID，用于表示管理员当前所处的管辖范围。若企业未进行管理域的划分，可直接传入根域&quot;1&quot;，此时表示针对当前企业的全部设备和账号进行接口CRUD。若企业配置了管理域划分，可结合当前管理员有权限管辖的域，传入对应的域 ID，域 ID 对应数值在页面「系统通用设置」-「管理员及权限」-「管理域列表」-“域ID”列</p>
 * @method Condition getCondition() 获取<p>过滤条件、分页参数</p><li>Name - String - 是否必填：否 - 操作符: eq,like  - 排序支持：否- 按账号虚拟组名称过滤。</li>
 * @method void setCondition(Condition $Condition) 设置<p>过滤条件、分页参数</p><li>Name - String - 是否必填：否 - 操作符: eq,like  - 排序支持：否- 按账号虚拟组名称过滤。</li>
 * @method integer getAccountGroupId() 获取<p>顶层目录分组ID，表示要查询哪个目录下的虚拟组</p>
 * @method void setAccountGroupId(integer $AccountGroupId) 设置<p>顶层目录分组ID，表示要查询哪个目录下的虚拟组</p>
 */
class DescribeAccountVirtualGroupsRequest extends AbstractModel
{
    /**
     * @var string <p>管理域ID，用于表示管理员当前所处的管辖范围。若企业未进行管理域的划分，可直接传入根域&quot;1&quot;，此时表示针对当前企业的全部设备和账号进行接口CRUD。若企业配置了管理域划分，可结合当前管理员有权限管辖的域，传入对应的域 ID，域 ID 对应数值在页面「系统通用设置」-「管理员及权限」-「管理域列表」-“域ID”列</p>
     */
    public $DomainInstanceId;

    /**
     * @var Condition <p>过滤条件、分页参数</p><li>Name - String - 是否必填：否 - 操作符: eq,like  - 排序支持：否- 按账号虚拟组名称过滤。</li>
     */
    public $Condition;

    /**
     * @var integer <p>顶层目录分组ID，表示要查询哪个目录下的虚拟组</p>
     */
    public $AccountGroupId;

    /**
     * @param string $DomainInstanceId <p>管理域ID，用于表示管理员当前所处的管辖范围。若企业未进行管理域的划分，可直接传入根域&quot;1&quot;，此时表示针对当前企业的全部设备和账号进行接口CRUD。若企业配置了管理域划分，可结合当前管理员有权限管辖的域，传入对应的域 ID，域 ID 对应数值在页面「系统通用设置」-「管理员及权限」-「管理域列表」-“域ID”列</p>
     * @param Condition $Condition <p>过滤条件、分页参数</p><li>Name - String - 是否必填：否 - 操作符: eq,like  - 排序支持：否- 按账号虚拟组名称过滤。</li>
     * @param integer $AccountGroupId <p>顶层目录分组ID，表示要查询哪个目录下的虚拟组</p>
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
        if (array_key_exists("DomainInstanceId",$param) and $param["DomainInstanceId"] !== null) {
            $this->DomainInstanceId = $param["DomainInstanceId"];
        }

        if (array_key_exists("Condition",$param) and $param["Condition"] !== null) {
            $this->Condition = new Condition();
            $this->Condition->deserialize($param["Condition"]);
        }

        if (array_key_exists("AccountGroupId",$param) and $param["AccountGroupId"] !== null) {
            $this->AccountGroupId = $param["AccountGroupId"];
        }
    }
}
