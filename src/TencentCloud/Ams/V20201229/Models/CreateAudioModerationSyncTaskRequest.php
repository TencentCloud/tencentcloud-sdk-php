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
namespace TencentCloud\Ams\V20201229\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateAudioModerationSyncTask请求参数结构体
 *
 * @method string getBizType() 获取<p>Biztype为策略的具体的编号，用于接口调度，在内容安全控制台中可配置。不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；调用时不传入Biztype代表采用默认的识别策略。</p>
 * @method void setBizType(string $BizType) 设置<p>Biztype为策略的具体的编号，用于接口调度，在内容安全控制台中可配置。不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；调用时不传入Biztype代表采用默认的识别策略。</p>
 * @method string getDataId() 获取<p>数据标识，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
 * @method void setDataId(string $DataId) 设置<p>数据标识，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
 * @method string getFileFormat() 获取<p>音频文件资源格式，当前支持格式：wav、mp3、m4a，请按照实际文件格式填入。</p>
 * @method void setFileFormat(string $FileFormat) 设置<p>音频文件资源格式，当前支持格式：wav、mp3、m4a，请按照实际文件格式填入。</p>
 * @method string getName() 获取<p>文件名称，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
 * @method void setName(string $Name) 设置<p>文件名称，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
 * @method string getFileContent() 获取<p>数据Base64编码，短音频同步接口仅支持传入音频内容；<br>支持范围：文件大小不能超过5M，时长不可超过60s；<br>支持格式：wav (PCM编码)、mp3、m4a (采样率：16kHz~48kHz，位深：16bit 小端，声道数：单声道/双声道，建议格式：16kHz/16bit/单声道)。</p>
 * @method void setFileContent(string $FileContent) 设置<p>数据Base64编码，短音频同步接口仅支持传入音频内容；<br>支持范围：文件大小不能超过5M，时长不可超过60s；<br>支持格式：wav (PCM编码)、mp3、m4a (采样率：16kHz~48kHz，位深：16bit 小端，声道数：单声道/双声道，建议格式：16kHz/16bit/单声道)。</p>
 * @method string getFileUrl() 获取<p>音频资源访问链接，与FileContent参数必须二选一输入；<br>支持范围及格式：同FileContent；</p>
 * @method void setFileUrl(string $FileUrl) 设置<p>音频资源访问链接，与FileContent参数必须二选一输入；<br>支持范围及格式：同FileContent；</p>
 * @method string getBizTag() 获取<p>业务自定的业务Tag</p>
 * @method void setBizTag(string $BizTag) 设置<p>业务自定的业务Tag</p>
 */
class CreateAudioModerationSyncTaskRequest extends AbstractModel
{
    /**
     * @var string <p>Biztype为策略的具体的编号，用于接口调度，在内容安全控制台中可配置。不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；调用时不传入Biztype代表采用默认的识别策略。</p>
     */
    public $BizType;

    /**
     * @var string <p>数据标识，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
     */
    public $DataId;

    /**
     * @var string <p>音频文件资源格式，当前支持格式：wav、mp3、m4a，请按照实际文件格式填入。</p>
     */
    public $FileFormat;

    /**
     * @var string <p>文件名称，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
     */
    public $Name;

    /**
     * @var string <p>数据Base64编码，短音频同步接口仅支持传入音频内容；<br>支持范围：文件大小不能超过5M，时长不可超过60s；<br>支持格式：wav (PCM编码)、mp3、m4a (采样率：16kHz~48kHz，位深：16bit 小端，声道数：单声道/双声道，建议格式：16kHz/16bit/单声道)。</p>
     */
    public $FileContent;

    /**
     * @var string <p>音频资源访问链接，与FileContent参数必须二选一输入；<br>支持范围及格式：同FileContent；</p>
     */
    public $FileUrl;

    /**
     * @var string <p>业务自定的业务Tag</p>
     */
    public $BizTag;

    /**
     * @param string $BizType <p>Biztype为策略的具体的编号，用于接口调度，在内容安全控制台中可配置。不同Biztype关联不同的业务场景与识别能力策略，调用前请确认正确的Biztype。Biztype仅为数字、字母与下划线的组合，长度为3-32个字符；调用时不传入Biztype代表采用默认的识别策略。</p>
     * @param string $DataId <p>数据标识，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
     * @param string $FileFormat <p>音频文件资源格式，当前支持格式：wav、mp3、m4a，请按照实际文件格式填入。</p>
     * @param string $Name <p>文件名称，可以由英文字母、数字、下划线、-、@#组成，不超过64个字符</p>
     * @param string $FileContent <p>数据Base64编码，短音频同步接口仅支持传入音频内容；<br>支持范围：文件大小不能超过5M，时长不可超过60s；<br>支持格式：wav (PCM编码)、mp3、m4a (采样率：16kHz~48kHz，位深：16bit 小端，声道数：单声道/双声道，建议格式：16kHz/16bit/单声道)。</p>
     * @param string $FileUrl <p>音频资源访问链接，与FileContent参数必须二选一输入；<br>支持范围及格式：同FileContent；</p>
     * @param string $BizTag <p>业务自定的业务Tag</p>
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
        if (array_key_exists("BizType",$param) and $param["BizType"] !== null) {
            $this->BizType = $param["BizType"];
        }

        if (array_key_exists("DataId",$param) and $param["DataId"] !== null) {
            $this->DataId = $param["DataId"];
        }

        if (array_key_exists("FileFormat",$param) and $param["FileFormat"] !== null) {
            $this->FileFormat = $param["FileFormat"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("FileContent",$param) and $param["FileContent"] !== null) {
            $this->FileContent = $param["FileContent"];
        }

        if (array_key_exists("FileUrl",$param) and $param["FileUrl"] !== null) {
            $this->FileUrl = $param["FileUrl"];
        }

        if (array_key_exists("BizTag",$param) and $param["BizTag"] !== null) {
            $this->BizTag = $param["BizTag"];
        }
    }
}
