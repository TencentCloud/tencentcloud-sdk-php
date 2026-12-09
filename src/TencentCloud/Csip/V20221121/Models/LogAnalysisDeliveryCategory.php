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
 * 一个日志分类的投递配置
 *
 * @method string getProduct() 获取<p>产品名称</p>
 * @method void setProduct(string $Product) 设置<p>产品名称</p>
 * @method string getLogCategory() 获取<p>日志分类</p>
 * @method void setLogCategory(string $LogCategory) 设置<p>日志分类</p>
 * @method integer getSwitch() 获取<p>分类级投递开关 0关闭 1开启</p>
 * @method void setSwitch(integer $Switch) 设置<p>分类级投递开关 0关闭 1开启</p>
 * @method integer getDeliveryStatus() 获取<p>分类级聚合投递状态，只读字段，写入时忽略。0未配置 1正常 2异常 4已关闭</p>
 * @method void setDeliveryStatus(integer $DeliveryStatus) 设置<p>分类级聚合投递状态，只读字段，写入时忽略。0未配置 1正常 2异常 4已关闭</p>
 * @method array getRuleGroups() 获取<p>该分类下的全部投递规则组。请求即完整集合：库里存在而本次未提交的规则组会被删除</p>
 * @method void setRuleGroups(array $RuleGroups) 设置<p>该分类下的全部投递规则组。请求即完整集合：库里存在而本次未提交的规则组会被删除</p>
 */
class LogAnalysisDeliveryCategory extends AbstractModel
{
    /**
     * @var string <p>产品名称</p>
     */
    public $Product;

    /**
     * @var string <p>日志分类</p>
     */
    public $LogCategory;

    /**
     * @var integer <p>分类级投递开关 0关闭 1开启</p>
     */
    public $Switch;

    /**
     * @var integer <p>分类级聚合投递状态，只读字段，写入时忽略。0未配置 1正常 2异常 4已关闭</p>
     */
    public $DeliveryStatus;

    /**
     * @var array <p>该分类下的全部投递规则组。请求即完整集合：库里存在而本次未提交的规则组会被删除</p>
     */
    public $RuleGroups;

    /**
     * @param string $Product <p>产品名称</p>
     * @param string $LogCategory <p>日志分类</p>
     * @param integer $Switch <p>分类级投递开关 0关闭 1开启</p>
     * @param integer $DeliveryStatus <p>分类级聚合投递状态，只读字段，写入时忽略。0未配置 1正常 2异常 4已关闭</p>
     * @param array $RuleGroups <p>该分类下的全部投递规则组。请求即完整集合：库里存在而本次未提交的规则组会被删除</p>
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("LogCategory",$param) and $param["LogCategory"] !== null) {
            $this->LogCategory = $param["LogCategory"];
        }

        if (array_key_exists("Switch",$param) and $param["Switch"] !== null) {
            $this->Switch = $param["Switch"];
        }

        if (array_key_exists("DeliveryStatus",$param) and $param["DeliveryStatus"] !== null) {
            $this->DeliveryStatus = $param["DeliveryStatus"];
        }

        if (array_key_exists("RuleGroups",$param) and $param["RuleGroups"] !== null) {
            $this->RuleGroups = [];
            foreach ($param["RuleGroups"] as $key => $value){
                $obj = new LogAnalysisDeliveryRuleGroup();
                $obj->deserialize($value);
                array_push($this->RuleGroups, $obj);
            }
        }
    }
}
