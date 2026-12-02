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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * YAML操作汇总
 *
 * @method integer getTotalItems() 获取总数
 * @method void setTotalItems(integer $TotalItems) 设置总数
 * @method integer getSuccessCount() 获取成功
 * @method void setSuccessCount(integer $SuccessCount) 设置成功
 * @method integer getFailedCount() 获取失败
 * @method void setFailedCount(integer $FailedCount) 设置失败
 * @method string getOperationType() 获取操作类型
 * @method void setOperationType(string $OperationType) 设置操作类型
 */
class YamlSummary extends AbstractModel
{
    /**
     * @var integer 总数
     */
    public $TotalItems;

    /**
     * @var integer 成功
     */
    public $SuccessCount;

    /**
     * @var integer 失败
     */
    public $FailedCount;

    /**
     * @var string 操作类型
     */
    public $OperationType;

    /**
     * @param integer $TotalItems 总数
     * @param integer $SuccessCount 成功
     * @param integer $FailedCount 失败
     * @param string $OperationType 操作类型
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
        if (array_key_exists("TotalItems",$param) and $param["TotalItems"] !== null) {
            $this->TotalItems = $param["TotalItems"];
        }

        if (array_key_exists("SuccessCount",$param) and $param["SuccessCount"] !== null) {
            $this->SuccessCount = $param["SuccessCount"];
        }

        if (array_key_exists("FailedCount",$param) and $param["FailedCount"] !== null) {
            $this->FailedCount = $param["FailedCount"];
        }

        if (array_key_exists("OperationType",$param) and $param["OperationType"] !== null) {
            $this->OperationType = $param["OperationType"];
        }
    }
}
