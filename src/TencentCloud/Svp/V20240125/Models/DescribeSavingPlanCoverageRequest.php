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
namespace TencentCloud\Svp\V20240125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSavingPlanCoverage请求参数结构体
 *
 * @method string getStartDate() 获取<p>费用起始日期，格式yyyy-MM-dd</p>
 * @method void setStartDate(string $StartDate) 设置<p>费用起始日期，格式yyyy-MM-dd</p>
 * @method string getEndDate() 获取<p>费用结束日期，格式yyyy-MM-dd</p>
 * @method void setEndDate(string $EndDate) 设置<p>费用结束日期，格式yyyy-MM-dd</p>
 * @method integer getOffset() 获取<p>分页偏移量，Offset=0表示第一页，如果Limit=100，则Offset=100表示第二页，Offset=200表示第三页，以此类推</p>
 * @method void setOffset(integer $Offset) 设置<p>分页偏移量，Offset=0表示第一页，如果Limit=100，则Offset=100表示第二页，Offset=200表示第三页，以此类推</p>
 * @method integer getLimit() 获取<p>数量，最大值为200</p>
 * @method void setLimit(integer $Limit) 设置<p>数量，最大值为200</p>
 * @method integer getPeriodType() 获取<p>取值包括1（缺省值）和2，1表示按天统计覆盖率，2表示按月统计覆盖率，此参数仅影响返回的RateSet聚合粒度，不影响返回的DetailSet</p>
 * @method void setPeriodType(integer $PeriodType) 设置<p>取值包括1（缺省值）和2，1表示按天统计覆盖率，2表示按月统计覆盖率，此参数仅影响返回的RateSet聚合粒度，不影响返回的DetailSet</p>
 * @method string getProductCode() 获取<p>产品编码</p>
 * @method void setProductCode(string $ProductCode) 设置<p>产品编码</p>
 * @method string getSubProductCode() 获取<p>子产品编码</p>
 * @method void setSubProductCode(string $SubProductCode) 设置<p>子产品编码</p>
 * @method integer getRegionId() 获取<p>地域id</p>
 * @method void setRegionId(integer $RegionId) 设置<p>地域id</p>
 * @method string getActionType() 获取<p>交易类型编码</p><p>枚举值：</p><ul><li>postpay_deduct_h： 小时结</li><li>postpay_deduct_d： 日结</li><li>postpay_deduct_m： 月结</li></ul>
 * @method void setActionType(string $ActionType) 设置<p>交易类型编码</p><p>枚举值：</p><ul><li>postpay_deduct_h： 小时结</li><li>postpay_deduct_d： 日结</li><li>postpay_deduct_m： 月结</li></ul>
 */
class DescribeSavingPlanCoverageRequest extends AbstractModel
{
    /**
     * @var string <p>费用起始日期，格式yyyy-MM-dd</p>
     */
    public $StartDate;

    /**
     * @var string <p>费用结束日期，格式yyyy-MM-dd</p>
     */
    public $EndDate;

    /**
     * @var integer <p>分页偏移量，Offset=0表示第一页，如果Limit=100，则Offset=100表示第二页，Offset=200表示第三页，以此类推</p>
     */
    public $Offset;

    /**
     * @var integer <p>数量，最大值为200</p>
     */
    public $Limit;

    /**
     * @var integer <p>取值包括1（缺省值）和2，1表示按天统计覆盖率，2表示按月统计覆盖率，此参数仅影响返回的RateSet聚合粒度，不影响返回的DetailSet</p>
     */
    public $PeriodType;

    /**
     * @var string <p>产品编码</p>
     */
    public $ProductCode;

    /**
     * @var string <p>子产品编码</p>
     */
    public $SubProductCode;

    /**
     * @var integer <p>地域id</p>
     */
    public $RegionId;

    /**
     * @var string <p>交易类型编码</p><p>枚举值：</p><ul><li>postpay_deduct_h： 小时结</li><li>postpay_deduct_d： 日结</li><li>postpay_deduct_m： 月结</li></ul>
     */
    public $ActionType;

    /**
     * @param string $StartDate <p>费用起始日期，格式yyyy-MM-dd</p>
     * @param string $EndDate <p>费用结束日期，格式yyyy-MM-dd</p>
     * @param integer $Offset <p>分页偏移量，Offset=0表示第一页，如果Limit=100，则Offset=100表示第二页，Offset=200表示第三页，以此类推</p>
     * @param integer $Limit <p>数量，最大值为200</p>
     * @param integer $PeriodType <p>取值包括1（缺省值）和2，1表示按天统计覆盖率，2表示按月统计覆盖率，此参数仅影响返回的RateSet聚合粒度，不影响返回的DetailSet</p>
     * @param string $ProductCode <p>产品编码</p>
     * @param string $SubProductCode <p>子产品编码</p>
     * @param integer $RegionId <p>地域id</p>
     * @param string $ActionType <p>交易类型编码</p><p>枚举值：</p><ul><li>postpay_deduct_h： 小时结</li><li>postpay_deduct_d： 日结</li><li>postpay_deduct_m： 月结</li></ul>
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
        if (array_key_exists("StartDate",$param) and $param["StartDate"] !== null) {
            $this->StartDate = $param["StartDate"];
        }

        if (array_key_exists("EndDate",$param) and $param["EndDate"] !== null) {
            $this->EndDate = $param["EndDate"];
        }

        if (array_key_exists("Offset",$param) and $param["Offset"] !== null) {
            $this->Offset = $param["Offset"];
        }

        if (array_key_exists("Limit",$param) and $param["Limit"] !== null) {
            $this->Limit = $param["Limit"];
        }

        if (array_key_exists("PeriodType",$param) and $param["PeriodType"] !== null) {
            $this->PeriodType = $param["PeriodType"];
        }

        if (array_key_exists("ProductCode",$param) and $param["ProductCode"] !== null) {
            $this->ProductCode = $param["ProductCode"];
        }

        if (array_key_exists("SubProductCode",$param) and $param["SubProductCode"] !== null) {
            $this->SubProductCode = $param["SubProductCode"];
        }

        if (array_key_exists("RegionId",$param) and $param["RegionId"] !== null) {
            $this->RegionId = $param["RegionId"];
        }

        if (array_key_exists("ActionType",$param) and $param["ActionType"] !== null) {
            $this->ActionType = $param["ActionType"];
        }
    }
}
