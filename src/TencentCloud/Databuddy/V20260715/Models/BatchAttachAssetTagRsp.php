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
 * 批量资产打标响应（仅出参）
 *
 * @method integer getSuccessCount() 获取打标成功的资产数量
 * @method void setSuccessCount(integer $SuccessCount) 设置打标成功的资产数量
 * @method integer getFailureCount() 获取打标失败的资产数量
 * @method void setFailureCount(integer $FailureCount) 设置打标失败的资产数量
 * @method array getResults() 获取各资产打标详细结果，与入参 Items 顺序一一对应
 * @method void setResults(array $Results) 设置各资产打标详细结果，与入参 Items 顺序一一对应
 */
class BatchAttachAssetTagRsp extends AbstractModel
{
    /**
     * @var integer 打标成功的资产数量
     */
    public $SuccessCount;

    /**
     * @var integer 打标失败的资产数量
     */
    public $FailureCount;

    /**
     * @var array 各资产打标详细结果，与入参 Items 顺序一一对应
     */
    public $Results;

    /**
     * @param integer $SuccessCount 打标成功的资产数量
     * @param integer $FailureCount 打标失败的资产数量
     * @param array $Results 各资产打标详细结果，与入参 Items 顺序一一对应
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
        if (array_key_exists("SuccessCount",$param) and $param["SuccessCount"] !== null) {
            $this->SuccessCount = $param["SuccessCount"];
        }

        if (array_key_exists("FailureCount",$param) and $param["FailureCount"] !== null) {
            $this->FailureCount = $param["FailureCount"];
        }

        if (array_key_exists("Results",$param) and $param["Results"] !== null) {
            $this->Results = [];
            foreach ($param["Results"] as $key => $value){
                $obj = new AttachAssetTagResult();
                $obj->deserialize($value);
                array_push($this->Results, $obj);
            }
        }
    }
}
