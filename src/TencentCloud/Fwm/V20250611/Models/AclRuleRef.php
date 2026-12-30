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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 引用了某共享模板的单条规则信息
 *
 * @method string getRuleId() 获取<p>规则Id</p>
 * @method void setRuleId(string $RuleId) 设置<p>规则Id</p>
 * @method string getGroupId() 获取<p>规则组Id</p>
 * @method void setGroupId(string $GroupId) 设置<p>规则组Id</p>
 * @method string getGroupName() 获取<p>规则组名称</p>
 * @method void setGroupName(string $GroupName) 设置<p>规则组名称</p>
 * @method string getProduct() 获取<p>所属产品</p>
 * @method void setProduct(string $Product) 设置<p>所属产品</p>
 * @method string getDescription() 获取<p>规则描述</p>
 * @method void setDescription(string $Description) 设置<p>规则描述</p>
 */
class AclRuleRef extends AbstractModel
{
    /**
     * @var string <p>规则Id</p>
     */
    public $RuleId;

    /**
     * @var string <p>规则组Id</p>
     */
    public $GroupId;

    /**
     * @var string <p>规则组名称</p>
     */
    public $GroupName;

    /**
     * @var string <p>所属产品</p>
     */
    public $Product;

    /**
     * @var string <p>规则描述</p>
     */
    public $Description;

    /**
     * @param string $RuleId <p>规则Id</p>
     * @param string $GroupId <p>规则组Id</p>
     * @param string $GroupName <p>规则组名称</p>
     * @param string $Product <p>所属产品</p>
     * @param string $Description <p>规则描述</p>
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
        if (array_key_exists("RuleId",$param) and $param["RuleId"] !== null) {
            $this->RuleId = $param["RuleId"];
        }

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }

        if (array_key_exists("GroupName",$param) and $param["GroupName"] !== null) {
            $this->GroupName = $param["GroupName"];
        }

        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }
    }
}
