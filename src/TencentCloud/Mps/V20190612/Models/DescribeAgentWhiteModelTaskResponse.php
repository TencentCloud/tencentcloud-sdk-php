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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeAgentWhiteModelTask返回参数结构体
 *
 * @method string getStatus() 获取<p>任务当前状态。 </p><p>枚举值：</p><ul><li>processing： 执行中</li><li>success： 成功</li><li>failed： 失败</li></ul>
 * @method void setStatus(string $Status) 设置<p>任务当前状态。 </p><p>枚举值：</p><ul><li>processing： 执行中</li><li>success： 成功</li><li>failed： 失败</li></ul>
 * @method string getErrorMessage() 获取<p>当任务状态为 FAILED 时，返回失败信息。</p>
 * @method void setErrorMessage(string $ErrorMessage) 设置<p>当任务状态为 FAILED 时，返回失败信息。</p>
 * @method string getVideoUrl() 获取<p>视频产物的 URL 地址</p>
 * @method void setVideoUrl(string $VideoUrl) 设置<p>视频产物的 URL 地址</p>
 * @method string getBlenderUrl() 获取<p>Blender 工程产物的 URL 地址。</p>
 * @method void setBlenderUrl(string $BlenderUrl) 设置<p>Blender 工程产物的 URL 地址。</p>
 * @method string getBriefUrl() 获取<p>简报产物的 URL 地址。</p>
 * @method void setBriefUrl(string $BriefUrl) 设置<p>简报产物的 URL 地址。</p>
 * @method WhiteModelUsage getUsage() 获取<p>用量汇总；未记账时为空。</p>
 * @method void setUsage(WhiteModelUsage $Usage) 设置<p>用量汇总；未记账时为空。</p>
 * @method integer getRenderDuration() 获取<p>渲染时长。</p><p>单位：秒</p>
 * @method void setRenderDuration(integer $RenderDuration) 设置<p>渲染时长。</p><p>单位：秒</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeAgentWhiteModelTaskResponse extends AbstractModel
{
    /**
     * @var string <p>任务当前状态。 </p><p>枚举值：</p><ul><li>processing： 执行中</li><li>success： 成功</li><li>failed： 失败</li></ul>
     */
    public $Status;

    /**
     * @var string <p>当任务状态为 FAILED 时，返回失败信息。</p>
     */
    public $ErrorMessage;

    /**
     * @var string <p>视频产物的 URL 地址</p>
     */
    public $VideoUrl;

    /**
     * @var string <p>Blender 工程产物的 URL 地址。</p>
     */
    public $BlenderUrl;

    /**
     * @var string <p>简报产物的 URL 地址。</p>
     */
    public $BriefUrl;

    /**
     * @var WhiteModelUsage <p>用量汇总；未记账时为空。</p>
     */
    public $Usage;

    /**
     * @var integer <p>渲染时长。</p><p>单位：秒</p>
     */
    public $RenderDuration;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Status <p>任务当前状态。 </p><p>枚举值：</p><ul><li>processing： 执行中</li><li>success： 成功</li><li>failed： 失败</li></ul>
     * @param string $ErrorMessage <p>当任务状态为 FAILED 时，返回失败信息。</p>
     * @param string $VideoUrl <p>视频产物的 URL 地址</p>
     * @param string $BlenderUrl <p>Blender 工程产物的 URL 地址。</p>
     * @param string $BriefUrl <p>简报产物的 URL 地址。</p>
     * @param WhiteModelUsage $Usage <p>用量汇总；未记账时为空。</p>
     * @param integer $RenderDuration <p>渲染时长。</p><p>单位：秒</p>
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
        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ErrorMessage",$param) and $param["ErrorMessage"] !== null) {
            $this->ErrorMessage = $param["ErrorMessage"];
        }

        if (array_key_exists("VideoUrl",$param) and $param["VideoUrl"] !== null) {
            $this->VideoUrl = $param["VideoUrl"];
        }

        if (array_key_exists("BlenderUrl",$param) and $param["BlenderUrl"] !== null) {
            $this->BlenderUrl = $param["BlenderUrl"];
        }

        if (array_key_exists("BriefUrl",$param) and $param["BriefUrl"] !== null) {
            $this->BriefUrl = $param["BriefUrl"];
        }

        if (array_key_exists("Usage",$param) and $param["Usage"] !== null) {
            $this->Usage = new WhiteModelUsage();
            $this->Usage->deserialize($param["Usage"]);
        }

        if (array_key_exists("RenderDuration",$param) and $param["RenderDuration"] !== null) {
            $this->RenderDuration = $param["RenderDuration"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
