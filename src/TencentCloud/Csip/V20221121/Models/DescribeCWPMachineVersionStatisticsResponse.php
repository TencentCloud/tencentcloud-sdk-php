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
 * DescribeCWPMachineVersionStatistics返回参数结构体
 *
 * @method integer getBasicVersionNum() 获取<p>基础版主机数</p>
 * @method void setBasicVersionNum(integer $BasicVersionNum) 设置<p>基础版主机数</p>
 * @method integer getProVersionNum() 获取<p>专业版主机数</p>
 * @method void setProVersionNum(integer $ProVersionNum) 设置<p>专业版主机数</p>
 * @method integer getFlagshipNum() 获取<p>旗舰版主机数</p>
 * @method void setFlagshipNum(integer $FlagshipNum) 设置<p>旗舰版主机数</p>
 * @method integer getGeneralNum() 获取<p>普惠版主机数</p>
 * @method void setGeneralNum(integer $GeneralNum) 设置<p>普惠版主机数</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeCWPMachineVersionStatisticsResponse extends AbstractModel
{
    /**
     * @var integer <p>基础版主机数</p>
     */
    public $BasicVersionNum;

    /**
     * @var integer <p>专业版主机数</p>
     */
    public $ProVersionNum;

    /**
     * @var integer <p>旗舰版主机数</p>
     */
    public $FlagshipNum;

    /**
     * @var integer <p>普惠版主机数</p>
     */
    public $GeneralNum;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param integer $BasicVersionNum <p>基础版主机数</p>
     * @param integer $ProVersionNum <p>专业版主机数</p>
     * @param integer $FlagshipNum <p>旗舰版主机数</p>
     * @param integer $GeneralNum <p>普惠版主机数</p>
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
        if (array_key_exists("BasicVersionNum",$param) and $param["BasicVersionNum"] !== null) {
            $this->BasicVersionNum = $param["BasicVersionNum"];
        }

        if (array_key_exists("ProVersionNum",$param) and $param["ProVersionNum"] !== null) {
            $this->ProVersionNum = $param["ProVersionNum"];
        }

        if (array_key_exists("FlagshipNum",$param) and $param["FlagshipNum"] !== null) {
            $this->FlagshipNum = $param["FlagshipNum"];
        }

        if (array_key_exists("GeneralNum",$param) and $param["GeneralNum"] !== null) {
            $this->GeneralNum = $param["GeneralNum"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
