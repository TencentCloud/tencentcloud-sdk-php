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
namespace TencentCloud\Waf\V20180125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeSkillSecScanResult返回参数结构体
 *
 * @method integer getResultCode() 获取<p>总体检测结论。</p><p>枚举值：</p><ul><li>0：未知</li><li>1：命中违规</li><li>2：无违规</li></ul>
 * @method void setResultCode(integer $ResultCode) 设置<p>总体检测结论。</p><p>枚举值：</p><ul><li>0：未知</li><li>1：命中违规</li><li>2：无违规</li></ul>
 * @method SkillScanQueryData getData() 获取<p>废弃，请使用AppSecResult字段</p>
 * @method void setData(SkillScanQueryData $Data) 设置<p>废弃，请使用AppSecResult字段</p>
 * @method SkillAppSecResult getAppSecResult() 获取<p>应用安全检测结果</p>
 * @method void setAppSecResult(SkillAppSecResult $AppSecResult) 设置<p>应用安全检测结果</p>
 * @method SkillContentSecResult getContentSecResult() 获取<p>内容安全检测结果</p>
 * @method void setContentSecResult(SkillContentSecResult $ContentSecResult) 设置<p>内容安全检测结果</p>
 * @method array getLinkSecResult() 获取<p>链接推广检测结果</p>
 * @method void setLinkSecResult(array $LinkSecResult) 设置<p>链接推广检测结果</p>
 * @method array getVirusDetectionResult() 获取<p>病毒识别检测结果</p>
 * @method void setVirusDetectionResult(array $VirusDetectionResult) 设置<p>病毒识别检测结果</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeSkillSecScanResultResponse extends AbstractModel
{
    /**
     * @var integer <p>总体检测结论。</p><p>枚举值：</p><ul><li>0：未知</li><li>1：命中违规</li><li>2：无违规</li></ul>
     */
    public $ResultCode;

    /**
     * @var SkillScanQueryData <p>废弃，请使用AppSecResult字段</p>
     */
    public $Data;

    /**
     * @var SkillAppSecResult <p>应用安全检测结果</p>
     */
    public $AppSecResult;

    /**
     * @var SkillContentSecResult <p>内容安全检测结果</p>
     */
    public $ContentSecResult;

    /**
     * @var array <p>链接推广检测结果</p>
     */
    public $LinkSecResult;

    /**
     * @var array <p>病毒识别检测结果</p>
     */
    public $VirusDetectionResult;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $ResultCode <p>总体检测结论。</p><p>枚举值：</p><ul><li>0：未知</li><li>1：命中违规</li><li>2：无违规</li></ul>
     * @param SkillScanQueryData $Data <p>废弃，请使用AppSecResult字段</p>
     * @param SkillAppSecResult $AppSecResult <p>应用安全检测结果</p>
     * @param SkillContentSecResult $ContentSecResult <p>内容安全检测结果</p>
     * @param array $LinkSecResult <p>链接推广检测结果</p>
     * @param array $VirusDetectionResult <p>病毒识别检测结果</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("ResultCode",$param) and $param["ResultCode"] !== null) {
            $this->ResultCode = $param["ResultCode"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = new SkillScanQueryData();
            $this->Data->deserialize($param["Data"]);
        }

        if (array_key_exists("AppSecResult",$param) and $param["AppSecResult"] !== null) {
            $this->AppSecResult = new SkillAppSecResult();
            $this->AppSecResult->deserialize($param["AppSecResult"]);
        }

        if (array_key_exists("ContentSecResult",$param) and $param["ContentSecResult"] !== null) {
            $this->ContentSecResult = new SkillContentSecResult();
            $this->ContentSecResult->deserialize($param["ContentSecResult"]);
        }

        if (array_key_exists("LinkSecResult",$param) and $param["LinkSecResult"] !== null) {
            $this->LinkSecResult = [];
            foreach ($param["LinkSecResult"] as $key => $value){
                $obj = new SkillLinkSecResult();
                $obj->deserialize($value);
                array_push($this->LinkSecResult, $obj);
            }
        }

        if (array_key_exists("VirusDetectionResult",$param) and $param["VirusDetectionResult"] !== null) {
            $this->VirusDetectionResult = [];
            foreach ($param["VirusDetectionResult"] as $key => $value){
                $obj = new SkillVirusDetectionResult();
                $obj->deserialize($value);
                array_push($this->VirusDetectionResult, $obj);
            }
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
