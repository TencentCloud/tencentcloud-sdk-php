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
namespace TencentCloud\Lkeap\V20240522\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ReconstructDocumentSSE返回参数结构体
 *
 * @method string getTaskId() 获取<p>任务ID。本次请求的唯一标识</p>
 * @method void setTaskId(string $TaskId) 设置<p>任务ID。本次请求的唯一标识</p>
 * @method string getResponseType() 获取<p>响应类型。1：返回进度信息， 2：返回解析结果</p>
 * @method void setResponseType(string $ResponseType) 设置<p>响应类型。1：返回进度信息， 2：返回解析结果</p>
 * @method string getProgress() 获取<p>进度。0~100</p>
 * @method void setProgress(string $Progress) 设置<p>进度。0~100</p>
 * @method string getProgressMessage() 获取<p>进度信息。</p>
 * @method void setProgressMessage(string $ProgressMessage) 设置<p>进度信息。</p>
 * @method string getDocumentRecognizeResultUrl() 获取<p>文档解析结果的临时下载地址。文件类型为zip压缩包，下载链接有效期30分钟。压缩包内包含<em>.md、</em>.json以及images文件夹。</p>
 * @method void setDocumentRecognizeResultUrl(string $DocumentRecognizeResultUrl) 设置<p>文档解析结果的临时下载地址。文件类型为zip压缩包，下载链接有效期30分钟。压缩包内包含<em>.md、</em>.json以及images文件夹。</p>
 * @method array getFailedPages() 获取<p>文档解析失败的页码。</p>
 * @method void setFailedPages(array $FailedPages) 设置<p>文档解析失败的页码。</p>
 * @method integer getFailPageNum() 获取<p>文档解析失败页数</p>
 * @method void setFailPageNum(integer $FailPageNum) 设置<p>文档解析失败页数</p>
 * @method integer getSuccessPageNum() 获取<p>文档解析成功页数</p>
 * @method void setSuccessPageNum(integer $SuccessPageNum) 设置<p>文档解析成功页数</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。本接口为流式响应接口，当请求成功时，RequestId 会被放在 HTTP 响应的 Header "X-TC-RequestId" 中。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。本接口为流式响应接口，当请求成功时，RequestId 会被放在 HTTP 响应的 Header "X-TC-RequestId" 中。
 */
class ReconstructDocumentSSEResponse extends AbstractModel
{
    /**
     * @var string <p>任务ID。本次请求的唯一标识</p>
     */
    public $TaskId;

    /**
     * @var string <p>响应类型。1：返回进度信息， 2：返回解析结果</p>
     */
    public $ResponseType;

    /**
     * @var string <p>进度。0~100</p>
     */
    public $Progress;

    /**
     * @var string <p>进度信息。</p>
     */
    public $ProgressMessage;

    /**
     * @var string <p>文档解析结果的临时下载地址。文件类型为zip压缩包，下载链接有效期30分钟。压缩包内包含<em>.md、</em>.json以及images文件夹。</p>
     */
    public $DocumentRecognizeResultUrl;

    /**
     * @var array <p>文档解析失败的页码。</p>
     */
    public $FailedPages;

    /**
     * @var integer <p>文档解析失败页数</p>
     */
    public $FailPageNum;

    /**
     * @var integer <p>文档解析成功页数</p>
     */
    public $SuccessPageNum;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。本接口为流式响应接口，当请求成功时，RequestId 会被放在 HTTP 响应的 Header "X-TC-RequestId" 中。
     */
    public $RequestId;

    /**
     * @param string $TaskId <p>任务ID。本次请求的唯一标识</p>
     * @param string $ResponseType <p>响应类型。1：返回进度信息， 2：返回解析结果</p>
     * @param string $Progress <p>进度。0~100</p>
     * @param string $ProgressMessage <p>进度信息。</p>
     * @param string $DocumentRecognizeResultUrl <p>文档解析结果的临时下载地址。文件类型为zip压缩包，下载链接有效期30分钟。压缩包内包含<em>.md、</em>.json以及images文件夹。</p>
     * @param array $FailedPages <p>文档解析失败的页码。</p>
     * @param integer $FailPageNum <p>文档解析失败页数</p>
     * @param integer $SuccessPageNum <p>文档解析成功页数</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。本接口为流式响应接口，当请求成功时，RequestId 会被放在 HTTP 响应的 Header "X-TC-RequestId" 中。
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
        if (array_key_exists("TaskId",$param) and $param["TaskId"] !== null) {
            $this->TaskId = $param["TaskId"];
        }

        if (array_key_exists("ResponseType",$param) and $param["ResponseType"] !== null) {
            $this->ResponseType = $param["ResponseType"];
        }

        if (array_key_exists("Progress",$param) and $param["Progress"] !== null) {
            $this->Progress = $param["Progress"];
        }

        if (array_key_exists("ProgressMessage",$param) and $param["ProgressMessage"] !== null) {
            $this->ProgressMessage = $param["ProgressMessage"];
        }

        if (array_key_exists("DocumentRecognizeResultUrl",$param) and $param["DocumentRecognizeResultUrl"] !== null) {
            $this->DocumentRecognizeResultUrl = $param["DocumentRecognizeResultUrl"];
        }

        if (array_key_exists("FailedPages",$param) and $param["FailedPages"] !== null) {
            $this->FailedPages = [];
            foreach ($param["FailedPages"] as $key => $value){
                $obj = new ReconstructDocumentFailedPage();
                $obj->deserialize($value);
                array_push($this->FailedPages, $obj);
            }
        }

        if (array_key_exists("FailPageNum",$param) and $param["FailPageNum"] !== null) {
            $this->FailPageNum = $param["FailPageNum"];
        }

        if (array_key_exists("SuccessPageNum",$param) and $param["SuccessPageNum"] !== null) {
            $this->SuccessPageNum = $param["SuccessPageNum"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
