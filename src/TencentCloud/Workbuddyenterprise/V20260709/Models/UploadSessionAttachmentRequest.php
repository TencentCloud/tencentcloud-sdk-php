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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UploadSessionAttachment请求参数结构体
 *
 * @method string getSessionId() 获取<p>目标会话 ID。内容、登记、确认三种模式都必须传。</p>
 * @method void setSessionId(string $SessionId) 设置<p>目标会话 ID。内容、登记、确认三种模式都必须传。</p>
 * @method string getFileName() 获取<p>文件名，含扩展名；服务端只取 basename，会剥掉路径。内容模式与登记模式必填，确认模式可省略。</p>
 * @method void setFileName(string $FileName) 设置<p>文件名，含扩展名；服务端只取 basename，会剥掉路径。内容模式与登记模式必填，确认模式可省略。</p>
 * @method string getFileContent() 获取<p>文件原始字节的标准 Base64（去掉 data:...;base64, 前缀），空字符串表示空文件。仅内容模式使用：与 FileSize、ArtifactId 三者互斥。受云 API 请求包 10 MB 限制，原文件约 7.5 MB 以内；更大的文件改用 FileSize 登记直传。</p>
 * @method void setFileContent(string $FileContent) 设置<p>文件原始字节的标准 Base64（去掉 data:...;base64, 前缀），空字符串表示空文件。仅内容模式使用：与 FileSize、ArtifactId 三者互斥。受云 API 请求包 10 MB 限制，原文件约 7.5 MB 以内；更大的文件改用 FileSize 登记直传。</p>
 * @method integer getFileSize() 获取<p>登记模式必填：声明的文件字节数，必须与实际上传的字节数一致，也是直传 PUT 的长度约束。与 FileContent、ArtifactId 互斥。超过服务端上限返回 InvalidParameterValue.AttachmentTooLarge。</p>
 * @method void setFileSize(integer $FileSize) 设置<p>登记模式必填：声明的文件字节数，必须与实际上传的字节数一致，也是直传 PUT 的长度约束。与 FileContent、ArtifactId 互斥。超过服务端上限返回 InvalidParameterValue.AttachmentTooLarge。</p>
 * @method string getArtifactId() 获取<p>确认模式必填：登记步骤返回的产物 ID。确认成功后该 ID 才能随 ACP session/prompt 引用。与 FileContent、FileSize 互斥；同一 ID 可重复确认（幂等）。</p>
 * @method void setArtifactId(string $ArtifactId) 设置<p>确认模式必填：登记步骤返回的产物 ID。确认成功后该 ID 才能随 ACP session/prompt 引用。与 FileContent、FileSize 互斥；同一 ID 可重复确认（幂等）。</p>
 * @method string getContentType() 获取<p>文件 MIME 类型，未知时可省略，省略时按扩展名推断。登记模式下该值写入直传签名，PUT 时必须原样带上同一个值，否则存储拒绝。</p>
 * @method void setContentType(string $ContentType) 设置<p>文件 MIME 类型，未知时可省略，省略时按扩展名推断。登记模式下该值写入直传签名，PUT 时必须原样带上同一个值，否则存储拒绝。</p>
 */
class UploadSessionAttachmentRequest extends AbstractModel
{
    /**
     * @var string <p>目标会话 ID。内容、登记、确认三种模式都必须传。</p>
     */
    public $SessionId;

    /**
     * @var string <p>文件名，含扩展名；服务端只取 basename，会剥掉路径。内容模式与登记模式必填，确认模式可省略。</p>
     */
    public $FileName;

    /**
     * @var string <p>文件原始字节的标准 Base64（去掉 data:...;base64, 前缀），空字符串表示空文件。仅内容模式使用：与 FileSize、ArtifactId 三者互斥。受云 API 请求包 10 MB 限制，原文件约 7.5 MB 以内；更大的文件改用 FileSize 登记直传。</p>
     */
    public $FileContent;

    /**
     * @var integer <p>登记模式必填：声明的文件字节数，必须与实际上传的字节数一致，也是直传 PUT 的长度约束。与 FileContent、ArtifactId 互斥。超过服务端上限返回 InvalidParameterValue.AttachmentTooLarge。</p>
     */
    public $FileSize;

    /**
     * @var string <p>确认模式必填：登记步骤返回的产物 ID。确认成功后该 ID 才能随 ACP session/prompt 引用。与 FileContent、FileSize 互斥；同一 ID 可重复确认（幂等）。</p>
     */
    public $ArtifactId;

    /**
     * @var string <p>文件 MIME 类型，未知时可省略，省略时按扩展名推断。登记模式下该值写入直传签名，PUT 时必须原样带上同一个值，否则存储拒绝。</p>
     */
    public $ContentType;

    /**
     * @param string $SessionId <p>目标会话 ID。内容、登记、确认三种模式都必须传。</p>
     * @param string $FileName <p>文件名，含扩展名；服务端只取 basename，会剥掉路径。内容模式与登记模式必填，确认模式可省略。</p>
     * @param string $FileContent <p>文件原始字节的标准 Base64（去掉 data:...;base64, 前缀），空字符串表示空文件。仅内容模式使用：与 FileSize、ArtifactId 三者互斥。受云 API 请求包 10 MB 限制，原文件约 7.5 MB 以内；更大的文件改用 FileSize 登记直传。</p>
     * @param integer $FileSize <p>登记模式必填：声明的文件字节数，必须与实际上传的字节数一致，也是直传 PUT 的长度约束。与 FileContent、ArtifactId 互斥。超过服务端上限返回 InvalidParameterValue.AttachmentTooLarge。</p>
     * @param string $ArtifactId <p>确认模式必填：登记步骤返回的产物 ID。确认成功后该 ID 才能随 ACP session/prompt 引用。与 FileContent、FileSize 互斥；同一 ID 可重复确认（幂等）。</p>
     * @param string $ContentType <p>文件 MIME 类型，未知时可省略，省略时按扩展名推断。登记模式下该值写入直传签名，PUT 时必须原样带上同一个值，否则存储拒绝。</p>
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
        if (array_key_exists("SessionId",$param) and $param["SessionId"] !== null) {
            $this->SessionId = $param["SessionId"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }

        if (array_key_exists("FileContent",$param) and $param["FileContent"] !== null) {
            $this->FileContent = $param["FileContent"];
        }

        if (array_key_exists("FileSize",$param) and $param["FileSize"] !== null) {
            $this->FileSize = $param["FileSize"];
        }

        if (array_key_exists("ArtifactId",$param) and $param["ArtifactId"] !== null) {
            $this->ArtifactId = $param["ArtifactId"];
        }

        if (array_key_exists("ContentType",$param) and $param["ContentType"] !== null) {
            $this->ContentType = $param["ContentType"];
        }
    }
}
