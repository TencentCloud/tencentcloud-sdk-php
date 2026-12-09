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
namespace TencentCloud\Cloudapp\V20220530\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SendMeasures请求参数结构体
 *
 * @method string getCloudappId() 获取<p>云应用实例 ID</p>
 * @method void setCloudappId(string $CloudappId) 设置<p>云应用实例 ID</p>
 * @method string getReportDate() 获取<p>用量推送时间</p>
 * @method void setReportDate(string $ReportDate) 设置<p>用量推送时间</p>
 * @method array getDosageList() 获取<p>用量明细列表</p>
 * @method void setDosageList(array $DosageList) 设置<p>用量明细列表</p>
 * @method string getDosageType() 获取<p>用量推送参数，取值为云应用商品后付费项定义的推量参数（ID）</p>
 * @method void setDosageType(string $DosageType) 设置<p>用量推送参数，取值为云应用商品后付费项定义的推量参数（ID）</p>
 */
class SendMeasuresRequest extends AbstractModel
{
    /**
     * @var string <p>云应用实例 ID</p>
     */
    public $CloudappId;

    /**
     * @var string <p>用量推送时间</p>
     */
    public $ReportDate;

    /**
     * @var array <p>用量明细列表</p>
     */
    public $DosageList;

    /**
     * @var string <p>用量推送参数，取值为云应用商品后付费项定义的推量参数（ID）</p>
     */
    public $DosageType;

    /**
     * @param string $CloudappId <p>云应用实例 ID</p>
     * @param string $ReportDate <p>用量推送时间</p>
     * @param array $DosageList <p>用量明细列表</p>
     * @param string $DosageType <p>用量推送参数，取值为云应用商品后付费项定义的推量参数（ID）</p>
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
        if (array_key_exists("CloudappId",$param) and $param["CloudappId"] !== null) {
            $this->CloudappId = $param["CloudappId"];
        }

        if (array_key_exists("ReportDate",$param) and $param["ReportDate"] !== null) {
            $this->ReportDate = $param["ReportDate"];
        }

        if (array_key_exists("DosageList",$param) and $param["DosageList"] !== null) {
            $this->DosageList = [];
            foreach ($param["DosageList"] as $key => $value){
                $obj = new DosageData();
                $obj->deserialize($value);
                array_push($this->DosageList, $obj);
            }
        }

        if (array_key_exists("DosageType",$param) and $param["DosageType"] !== null) {
            $this->DosageType = $param["DosageType"];
        }
    }
}
