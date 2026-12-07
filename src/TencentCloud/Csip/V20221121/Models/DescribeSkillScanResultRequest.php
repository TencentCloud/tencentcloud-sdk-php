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
 * DescribeSkillScanResult请求参数结构体
 *
 * @method string getContentHash() 获取<p>ZIP 文件的 SHA256 Hash<br>参数格式：sha256:&lt;64位hex&gt;</p>
 * @method void setContentHash(string $ContentHash) 设置<p>ZIP 文件的 SHA256 Hash<br>参数格式：sha256:&lt;64位hex&gt;</p>
 * @method integer getEngineVersion() 获取<p>指定引擎版本号<br>取值参考：由 CreateSkillScan 接口返回</p>
 * @method void setEngineVersion(integer $EngineVersion) 设置<p>指定引擎版本号<br>取值参考：由 CreateSkillScan 接口返回</p>
 * @method integer getReportURLExpireHours() 获取<p>报告签名地址有效期<br>单位：小时<br>默认值：8760（1年）<br>补充说明：对返回的 ReportURL 生效</p>
 * @method void setReportURLExpireHours(integer $ReportURLExpireHours) 设置<p>报告签名地址有效期<br>单位：小时<br>默认值：8760（1年）<br>补充说明：对返回的 ReportURL 生效</p>
 */
class DescribeSkillScanResultRequest extends AbstractModel
{
    /**
     * @var string <p>ZIP 文件的 SHA256 Hash<br>参数格式：sha256:&lt;64位hex&gt;</p>
     */
    public $ContentHash;

    /**
     * @var integer <p>指定引擎版本号<br>取值参考：由 CreateSkillScan 接口返回</p>
     */
    public $EngineVersion;

    /**
     * @var integer <p>报告签名地址有效期<br>单位：小时<br>默认值：8760（1年）<br>补充说明：对返回的 ReportURL 生效</p>
     */
    public $ReportURLExpireHours;

    /**
     * @param string $ContentHash <p>ZIP 文件的 SHA256 Hash<br>参数格式：sha256:&lt;64位hex&gt;</p>
     * @param integer $EngineVersion <p>指定引擎版本号<br>取值参考：由 CreateSkillScan 接口返回</p>
     * @param integer $ReportURLExpireHours <p>报告签名地址有效期<br>单位：小时<br>默认值：8760（1年）<br>补充说明：对返回的 ReportURL 生效</p>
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
        if (array_key_exists("ContentHash",$param) and $param["ContentHash"] !== null) {
            $this->ContentHash = $param["ContentHash"];
        }

        if (array_key_exists("EngineVersion",$param) and $param["EngineVersion"] !== null) {
            $this->EngineVersion = $param["EngineVersion"];
        }

        if (array_key_exists("ReportURLExpireHours",$param) and $param["ReportURLExpireHours"] !== null) {
            $this->ReportURLExpireHours = $param["ReportURLExpireHours"];
        }
    }
}
