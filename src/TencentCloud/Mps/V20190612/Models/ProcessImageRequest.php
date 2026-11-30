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
 * ProcessImage请求参数结构体
 *
 * @method MediaInputInfo getInputInfo() 获取<p>图片处理的文件输入信息。</p>
 * @method void setInputInfo(MediaInputInfo $InputInfo) 设置<p>图片处理的文件输入信息。</p>
 * @method TaskOutputStorage getOutputStorage() 获取<p>图片处理输出文件的目标存储。不填则继承 InputInfo 中的存储位置。</p>
 * @method void setOutputStorage(TaskOutputStorage $OutputStorage) 设置<p>图片处理输出文件的目标存储。不填则继承 InputInfo 中的存储位置。</p>
 * @method string getOutputDir() 获取<p>图片处理生成的文件输出的路径。如果不填表示与 InputInfo 中文件所在的目录一致。如果是目录，如<code>/image/201907/</code>，表示继承原文件名输出到该目录。</p>
 * @method void setOutputDir(string $OutputDir) 设置<p>图片处理生成的文件输出的路径。如果不填表示与 InputInfo 中文件所在的目录一致。如果是目录，如<code>/image/201907/</code>，表示继承原文件名输出到该目录。</p>
 * @method string getOutputPath() 获取<p>输出路径，可以为相对路径或者绝对路径。<br>若需定义输出路径，路径需以<code>.{format}</code>结尾。变量名请参考 <a href="https://cloud.tencent.com/document/product/862/37039">文件名变量说明</a>。<br>相对路径示例：</p><li>文件名_{变量名}.{format}</li><li>文件名.{format}</li>绝对路径示例：<li>/自定义路径/文件名_{变量名}.{format}</li>如果不填，则默认为相对路径：{inputName}.{format}。
 * @method void setOutputPath(string $OutputPath) 设置<p>输出路径，可以为相对路径或者绝对路径。<br>若需定义输出路径，路径需以<code>.{format}</code>结尾。变量名请参考 <a href="https://cloud.tencent.com/document/product/862/37039">文件名变量说明</a>。<br>相对路径示例：</p><li>文件名_{变量名}.{format}</li><li>文件名.{format}</li>绝对路径示例：<li>/自定义路径/文件名_{变量名}.{format}</li>如果不填，则默认为相对路径：{inputName}.{format}。
 * @method integer getDefinition() 获取<p>图片处理模板唯一标识。<br>图片模板功能内测中，如需使用请提交工单申请。</p>
 * @method void setDefinition(integer $Definition) 设置<p>图片处理模板唯一标识。<br>图片模板功能内测中，如需使用请提交工单申请。</p>
 * @method string getResourceId() 获取<p>资源ID，需要保证对应资源是开启状态。默认为账号主资源ID。</p>
 * @method void setResourceId(string $ResourceId) 设置<p>资源ID，需要保证对应资源是开启状态。默认为账号主资源ID。</p>
 * @method ImageTaskInput getImageTask() 获取<p>图片处理参数。</p>
 * @method void setImageTask(ImageTaskInput $ImageTask) 设置<p>图片处理参数。</p>
 * @method integer getScheduleId() 获取<p>图片处理编排场景 ID。</p><ul><li>30000：文字水印擦除</li><li>30010：图片扩展</li><li>30100：换装场景</li><li>30030：印花提取</li><li>30040：图片修复</li></ul>
 * @method void setScheduleId(integer $ScheduleId) 设置<p>图片处理编排场景 ID。</p><ul><li>30000：文字水印擦除</li><li>30010：图片扩展</li><li>30100：换装场景</li><li>30030：印花提取</li><li>30040：图片修复</li></ul>
 * @method AddOnParameter getAddOnParameter() 获取<p>图片处理附加参数。</p>
 * @method void setAddOnParameter(AddOnParameter $AddOnParameter) 设置<p>图片处理附加参数。</p>
 * @method TaskNotifyConfig getTaskNotifyConfig() 获取<p>任务的事件通知信息，不填代表不获取事件通知。</p><ul><li>当前仅支持 URL 形式回调。</li></ul>
 * @method void setTaskNotifyConfig(TaskNotifyConfig $TaskNotifyConfig) 设置<p>任务的事件通知信息，不填代表不获取事件通知。</p><ul><li>当前仅支持 URL 形式回调。</li></ul>
 * @method string getStdExtInfo() 获取<p>图片处理拓展参数。</p>
 * @method void setStdExtInfo(string $StdExtInfo) 设置<p>图片处理拓展参数。</p>
 */
class ProcessImageRequest extends AbstractModel
{
    /**
     * @var MediaInputInfo <p>图片处理的文件输入信息。</p>
     */
    public $InputInfo;

    /**
     * @var TaskOutputStorage <p>图片处理输出文件的目标存储。不填则继承 InputInfo 中的存储位置。</p>
     */
    public $OutputStorage;

    /**
     * @var string <p>图片处理生成的文件输出的路径。如果不填表示与 InputInfo 中文件所在的目录一致。如果是目录，如<code>/image/201907/</code>，表示继承原文件名输出到该目录。</p>
     */
    public $OutputDir;

    /**
     * @var string <p>输出路径，可以为相对路径或者绝对路径。<br>若需定义输出路径，路径需以<code>.{format}</code>结尾。变量名请参考 <a href="https://cloud.tencent.com/document/product/862/37039">文件名变量说明</a>。<br>相对路径示例：</p><li>文件名_{变量名}.{format}</li><li>文件名.{format}</li>绝对路径示例：<li>/自定义路径/文件名_{变量名}.{format}</li>如果不填，则默认为相对路径：{inputName}.{format}。
     */
    public $OutputPath;

    /**
     * @var integer <p>图片处理模板唯一标识。<br>图片模板功能内测中，如需使用请提交工单申请。</p>
     */
    public $Definition;

    /**
     * @var string <p>资源ID，需要保证对应资源是开启状态。默认为账号主资源ID。</p>
     */
    public $ResourceId;

    /**
     * @var ImageTaskInput <p>图片处理参数。</p>
     */
    public $ImageTask;

    /**
     * @var integer <p>图片处理编排场景 ID。</p><ul><li>30000：文字水印擦除</li><li>30010：图片扩展</li><li>30100：换装场景</li><li>30030：印花提取</li><li>30040：图片修复</li></ul>
     */
    public $ScheduleId;

    /**
     * @var AddOnParameter <p>图片处理附加参数。</p>
     */
    public $AddOnParameter;

    /**
     * @var TaskNotifyConfig <p>任务的事件通知信息，不填代表不获取事件通知。</p><ul><li>当前仅支持 URL 形式回调。</li></ul>
     */
    public $TaskNotifyConfig;

    /**
     * @var string <p>图片处理拓展参数。</p>
     */
    public $StdExtInfo;

    /**
     * @param MediaInputInfo $InputInfo <p>图片处理的文件输入信息。</p>
     * @param TaskOutputStorage $OutputStorage <p>图片处理输出文件的目标存储。不填则继承 InputInfo 中的存储位置。</p>
     * @param string $OutputDir <p>图片处理生成的文件输出的路径。如果不填表示与 InputInfo 中文件所在的目录一致。如果是目录，如<code>/image/201907/</code>，表示继承原文件名输出到该目录。</p>
     * @param string $OutputPath <p>输出路径，可以为相对路径或者绝对路径。<br>若需定义输出路径，路径需以<code>.{format}</code>结尾。变量名请参考 <a href="https://cloud.tencent.com/document/product/862/37039">文件名变量说明</a>。<br>相对路径示例：</p><li>文件名_{变量名}.{format}</li><li>文件名.{format}</li>绝对路径示例：<li>/自定义路径/文件名_{变量名}.{format}</li>如果不填，则默认为相对路径：{inputName}.{format}。
     * @param integer $Definition <p>图片处理模板唯一标识。<br>图片模板功能内测中，如需使用请提交工单申请。</p>
     * @param string $ResourceId <p>资源ID，需要保证对应资源是开启状态。默认为账号主资源ID。</p>
     * @param ImageTaskInput $ImageTask <p>图片处理参数。</p>
     * @param integer $ScheduleId <p>图片处理编排场景 ID。</p><ul><li>30000：文字水印擦除</li><li>30010：图片扩展</li><li>30100：换装场景</li><li>30030：印花提取</li><li>30040：图片修复</li></ul>
     * @param AddOnParameter $AddOnParameter <p>图片处理附加参数。</p>
     * @param TaskNotifyConfig $TaskNotifyConfig <p>任务的事件通知信息，不填代表不获取事件通知。</p><ul><li>当前仅支持 URL 形式回调。</li></ul>
     * @param string $StdExtInfo <p>图片处理拓展参数。</p>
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
        if (array_key_exists("InputInfo",$param) and $param["InputInfo"] !== null) {
            $this->InputInfo = new MediaInputInfo();
            $this->InputInfo->deserialize($param["InputInfo"]);
        }

        if (array_key_exists("OutputStorage",$param) and $param["OutputStorage"] !== null) {
            $this->OutputStorage = new TaskOutputStorage();
            $this->OutputStorage->deserialize($param["OutputStorage"]);
        }

        if (array_key_exists("OutputDir",$param) and $param["OutputDir"] !== null) {
            $this->OutputDir = $param["OutputDir"];
        }

        if (array_key_exists("OutputPath",$param) and $param["OutputPath"] !== null) {
            $this->OutputPath = $param["OutputPath"];
        }

        if (array_key_exists("Definition",$param) and $param["Definition"] !== null) {
            $this->Definition = $param["Definition"];
        }

        if (array_key_exists("ResourceId",$param) and $param["ResourceId"] !== null) {
            $this->ResourceId = $param["ResourceId"];
        }

        if (array_key_exists("ImageTask",$param) and $param["ImageTask"] !== null) {
            $this->ImageTask = new ImageTaskInput();
            $this->ImageTask->deserialize($param["ImageTask"]);
        }

        if (array_key_exists("ScheduleId",$param) and $param["ScheduleId"] !== null) {
            $this->ScheduleId = $param["ScheduleId"];
        }

        if (array_key_exists("AddOnParameter",$param) and $param["AddOnParameter"] !== null) {
            $this->AddOnParameter = new AddOnParameter();
            $this->AddOnParameter->deserialize($param["AddOnParameter"]);
        }

        if (array_key_exists("TaskNotifyConfig",$param) and $param["TaskNotifyConfig"] !== null) {
            $this->TaskNotifyConfig = new TaskNotifyConfig();
            $this->TaskNotifyConfig->deserialize($param["TaskNotifyConfig"]);
        }

        if (array_key_exists("StdExtInfo",$param) and $param["StdExtInfo"] !== null) {
            $this->StdExtInfo = $param["StdExtInfo"];
        }
    }
}
